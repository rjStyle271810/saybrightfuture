# API plan

Phase 0 route contract for Next.js Route Handlers. Public pages may call the same server-side services directly to avoid internal HTTP requests. All paths below are proposed.

| Scope | Planned endpoints | Contract |
| --- | --- | --- |
| Public content | GET `/api/v1/public/pages`, `/pages/[slug]`, `/posts`, `/posts/[slug]`, `/banners`, `/services`, `/products`, `/testimonials`, `/faqs` within the public prefix | Return allowlisted fields of eligible published content and assigned public custom fields. Add detail routes to configurable types only when enabled. |
| Public site configuration | GET `/api/v1/public/menus/[location]`, `/api/v1/public/settings` | Return visible menu links and public settings, including safe SEO defaults. |
| Public forms | GET `/api/v1/public/forms/[key]`, POST `/api/v1/public/forms/[key]/submissions` | Return displayable form configuration. Validate and rate-limit submission on the server, then provide a verified thank-you flow without disclosing the submitted values or sequential ID. |
| Admin content | `/api/v1/admin/pages`, `/api/v1/admin/posts`, and equivalent enabled module routes | List and create on collections, read and update by ID, delete according to permission, and provide scoped actions for publish, reorder, bulk updates and revisions. |
| Admin configuration | `/api/v1/admin/modules`, `/api/v1/admin/field-groups`, `/api/v1/admin/settings`, `/api/v1/admin/menus`, `/api/v1/admin/redirects`, `/api/v1/admin/seo` | Check module visibility and the action permission. Restrict global visibility changes to Superadmin. Validate nested and scoped mutations on the server. |
| Admin operations | `/api/v1/admin/media`, `/api/v1/admin/forms`, `/api/v1/admin/submissions`, `/api/v1/admin/users`, `/api/v1/admin/roles`, `/api/v1/admin/notifications`, `/api/v1/admin/audit-logs` | Enforce operation-level access and ownership where applicable. Paginate collections. Apply access checks to export and file operations. |

Example success body

```json
{"data":[],"meta":{"page":1,"pageSize":25,"total":0}}
```

Example error body

```json
{"error":{"code":"VALIDATION_ERROR","message":"Check the submitted fields.","fields":{"title":"Title is required."}}}
```

Default HTTP behavior uses 200 for reads and updates, 201 for creation, 400 for malformed requests, 401 for missing or expired authentication, 403 for denied permissions or disabled admin module operations, 404 for missing resources or disabled public routes, 409 for conflicts, 422 for field validation and 429 for rate limits. Use a 204 response with an empty body where appropriate. Do not expose internal exception details.

Admin lists validate and bound page size, search terms, filters and sort keys. Apply permission and ownership filters before counting or paging. Cookie-authenticated writes require the chosen CSRF controls. Keep administrative and other user-specific responses private and uncached.

## Public page metadata

Every public page resolves an SEO object from the same published data and site defaults used by the renderer. Content detail responses can include the resolved fields. The SSR route registry supplies metadata for listing and other public routes. Store per-route edits under authenticated SEO management.

The resolved SEO object contains title, description, canonical URL, robots directives, and Open Graph title, description and absolute thumbnail URL. Render that data in the initial HTML through the App Router metadata layer. Pages eligible for indexing are included in the sitemap. Previews, authentication, admin and verified thank-you routes are excluded from public indexing. When content, metadata, route settings or a referenced image changes, invalidate the affected route and metadata cache after the database commit.

Verify rendered HTML and public image retrieval at representative detail, listing and home routes, then run the same checks against the full public route inventory before release.

## Implemented foundation endpoint

`GET /api/v1/health` performs a live database query. It returns HTTP 200 with `{"status":"ready"}` or HTTP 503 with `{"status":"unavailable"}`. Responses use `Cache-Control: no-store` and omit database connection details.

## Phase 2 authentication endpoints

- `POST /api/v1/auth/login|register|forgot|reset|verify|logout|change-password` handles credential authentication and account recovery. Verification requires the password chosen at registration. The server chooses Subscriber for public registrations.
- `GET /api/v1/auth/profile` and `PATCH /api/v1/auth/profile` use the signed-in account and apply own-profile permissions.
- `GET /api/v1/auth/oauth/{provider}` initiates a configured provider flow and `GET /api/v1/auth/oauth/{provider}/callback` completes it. Provider identities are linked transactionally to new Subscriber accounts. Existing email addresses require a separate linking flow and are never linked automatically.
- `GET /api/v1/admin/users` lists users with a server-side page limit. `POST` invites a user and `PATCH` applies a profile, status, role or permission-override change after checking the actor against the requested operation.
