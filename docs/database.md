# Database plan

Phase 0 design for MySQL 8 using mysql2. Phase 1 introduces the migration runner and connection pool. Subsequent phases add tables when their owning module is implemented.

| Area | Tables and relationships |
| --- | --- |
| Identity | `users` belongs to `roles`. Unique normalized email. `accounts` belongs to users and has a unique provider/provider-account pair. `sessions` and `verification_tokens` index expiration and store token hashes. `login_rate_limits` tracks expiring attempt counters. |
| Authorization | `permissions` has a unique module/action/scope tuple. `role_permissions` and `user_permission_overrides` link subjects to permissions with composite uniqueness. Overrides record explicit allow or deny. |
| Modules and content | `modules` has a unique key, enabled flag and navigation order. `module_settings` belongs to modules. `content_entries` belongs to module and author and stores title, rich text, optional route scope and slug, status, UTC publish dates and manual position. `content_revisions` records immutable snapshots, actor and sequence. |
| Taxonomy | `categories` and `tags` have scoped slugs. `content_categories` and `content_tags` enforce unique entry-term pairs. |
| Custom fields | `acf_field_groups` stores assignment rules and revision. `acf_fields` belongs to a group with a stable field key, optional parent and configuration. `acf_field_values` stores validated values, including ordered nested rows, against stable keys and an owning content or settings record. |
| Media | `media` stores storage key, category, MIME type, size, dimensions, editable metadata and uploader. `media_variants` references media and records variant type and dimensions. `media_usages` tracks where assets are referenced, including SEO images. |
| Navigation and settings | `menus` stores names and unique location keys. `menu_items` belongs to a menu and can reference a parent item in the same menu. Index menu, parent and position. `settings` stores named settings and `social_links` stores unique platform identifiers with URLs. |
| Forms | `forms` has a unique key and enabled status. `form_fields` stores ordered definitions. `form_submissions` belongs to the form and stores validated values, submission status, UTC date and source path. Keep definition snapshots sufficient to interpret historical submissions. |
| Notifications and audit | `notifications` stores event type and destination; `notification_read_states` records per-user state. `audit_logs` records actor, action, entity, result and UTC timestamp. Redact secrets, authentication tokens and sensitive submitted values. |
| SEO and redirects | `seo_metadata` stores entry-specific or registered route-specific overrides. `redirects` stores a unique normalized source path, destination, enabled flag and status. |

## SEO ownership and publication

A public content entry can have one SEO record keyed by entry ID. Reserve a unique normalized route key for public pages with no content entry, including listing routes. Enforce exactly one owner per metadata record. This lets entry metadata survive slug changes while preserving independently editable metadata for listing pages.

Store SEO title, description, optional canonical override, robots directives, Open Graph title, description and thumbnail media ID. Resolve missing titles and descriptions from route or content data and the thumbnail from public page media or the configured site-wide social image. Track referenced thumbnails as media usages. Verify that the final canonical and image URLs are absolute and that the image is publicly retrievable. Keep SEO edits and content revision snapshots consistent so drafts and private media cannot leak through public metadata.

Use a unique route scope/slug constraint for entries that have detail routes. Validate collisions with reserved routes and redirects in the publishing service. Commit a published slug change, its optional 301 and audit record together. Invalidate affected content, metadata and sitemap caches after commit.

## Integrity and migration

- Use InnoDB, foreign keys and parameterized SQL. Prefer explicit restrictions for referenced user content and media. Cascade dependent junction rows only where ownership permits it.
- Index public lookup by module, scope and slug. Start with composite indexes supporting module/status/publish time, module/author/update time, and module/position/ID. Validate against real queries before adding more indexes.
- Use stable ID tie-breakers for sort and pagination. Keep UTC timestamps and apply the configured website timezone for display.
- Use transactions for multi-record edits, revision and audit writes, and invariants such as retaining the final active Superadmin.
- Track ordered migration filenames and checksums. MySQL DDL can commit implicitly, so validate against a disposable schema and back up before production migrations.
- Use separate runtime and migration credentials with the minimum privileges needed. Development seeds create the ten local accounts and keep generated passwords in the ignored local credentials file. Never run development user seeds in production.

## Phase 2 schema

Migrations 0002–0014 create users, roles, permissions, role and user grants, sessions, verification tokens, OAuth accounts, auth rate limits and audit logs. The final three migrations seed the permission catalog and role defaults. The migration account requires UPDATE on seed tables when those migrations first run. Credentials and raw session and verification tokens are never stored in their SQL columns. Password hashes use scrypt, and session and verification tokens are represented by SHA-256 digests.
