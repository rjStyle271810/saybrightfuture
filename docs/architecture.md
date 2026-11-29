# Application architecture

Phase 0 design for SayBrightFuture. This document describes the proposed application.

## Stack and execution

Use the Next.js App Router, React, Node.js and JavaScript. Bootstrap 5, CSS variables and custom CSS provide the admin shell and support the existing public frontend. MySQL 8 and mysql2 provide relational persistence. Select optional dependencies in the first phase that needs them and verify compatibility before installation.

Run the local application and production deployment from the same codebase. Supply environment-specific URLs, database credentials, secrets and storage settings at runtime. Keep the existing HTML archive as the conversion reference and use the route and section inventory in [Frontend mapping](frontend-mapping.md).

## Folder structure

| Path | Responsibility |
| --- | --- |
| `src/app/(site)/` | Public pages, route layouts and loading/error states |
| `src/app/admin/` | Authenticated admin shell and dedicated module routes |
| `src/app/api/v1/` | Versioned public and admin route handlers |
| `src/components/` | Reusable public and admin UI, grouped by feature |
| `src/lib/server/` | Database pool, repositories, application services, authentication, permissions, SEO and storage adapters |
| `src/lib/validation/` | Shared input schemas with authoritative server validation |
| `src/styles/` | Bootstrap overrides, frontend styles and theme tokens |
| `database/migrations/`, `database/seeds/` | Versioned migrations and environment-specific seed scripts |
| `public/` | Static frontend assets |
| `storage/` | Local media storage behind the storage adapter |
| `data/` | Development account documentation and ignored local credentials |
| `tests/` | Unit, database integration and browser tests |
| `docs/`, `docs/prompts/` | Architecture, handover, operational references and phase requirements |

## Request and data boundaries

- Public server components and versioned public APIs call the same services. Services query repositories and project published, enabled data into public response shapes. Public server components can use server-side services directly.
- The admin layout owns persistent navigation, theme and global controls. Admin pages and route handlers enforce authentication, module visibility, action permissions and ownership when applicable. Mutations validate inputs before using parameterized queries and write audit records for relevant operations.
- Public and admin route handlers share response conventions and place server errors behind stable error codes. Admin and preview responses use private cache policies. Public caches key by route or entity and invalidate after committed changes. Independent page sections can stream through their own loading boundaries.
- Content writes use transactions for entries, custom values, SEO metadata, revisions and redirects when applicable. Stores for uploads, form submissions, sessions and auditing follow their respective access and retention rules.
- Media operations use an adapter for local files and later object storage. Track file references, validate uploads on the server and serve generated variants through a managed public URL where visibility permits.

## Public route SEO

Every public page, including the homepage, listing pages, taxonomy archives and published detail pages, must emit server-rendered metadata. The shared resolver supplies a page title, description, absolute canonical URL, robots directives, and social previews with Open Graph title, description, absolute image URL and image alt text. Twitter cards use the same resolved values. The CMS supports page-specific SEO and social overrides. When fields are absent, fall back to meaningful route or content values and then configured site defaults. Choose the social image from the override, a suitable route or entry image, then a site-wide public default.

Use the same publication rules for metadata and sitemap eligibility. Apply noindex to previews, gated thank-you screens and error pages as appropriate. Keep draft metadata private. Validate canonical and social image URLs, use a configured public site origin, and invalidate page and metadata caches together when published data, settings or referenced media change. Preserve changed published URLs through redirect records where configured. Verify raw response HTML, public image accessibility, sitemap inclusion, cache refresh and redirect behavior by route before declaring SEO complete.

## Integration sequence

Plan route ownership, SEO fields and default fallbacks during foundation and content modeling. Connect fields and media in the relevant CMS phases. Wire the shared metadata resolver when each public route is introduced. Verify the full route matrix, cache behavior, sitemap, robots and redirects in the SEO and testing phases.
