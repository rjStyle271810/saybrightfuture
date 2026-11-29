# Test plan

Phase 0 defines the coverage below. Test execution begins when its corresponding runtime feature is available. Record the command, environment and result in the handover checkpoint.

| Area | Acceptance coverage |
| --- | --- |
| Foundation | Dependency install and production build, MySQL 8 connectivity, migrations and repeat migration run against a disposable database, admin shell at narrow and wide widths |
| Authentication and authorization | Registration defaults, email verification, login, expiration, reset, OAuth linking, disabled accounts, final Superadmin protection, ownership restrictions, permission overrides and direct API denial |
| Content and configuration | Page CRUD, content status transitions, ordering and pagination, revision restore, module disable and re-enable, required fields, conditional logic, field assignments and nested values |
| Media and navigation | Valid and rejected uploads, supported conversions, image variants, usage tracking, replacement, nested menu ordering and public visibility |
| Forms | Valid and invalid submission, storage, spam controls, export, permission checks and expired or invalid thank-you verification |
| Public pages | Archived page parity, links and interactions, metadata, sitemap, redirects, disabled routes and missing page responses |
| Responsive behavior | Public and admin layouts at 320, 375, 390, 768, 1024, 1280, 1440 and 1920 pixels, with portrait and landscape checks |

## Public page SEO acceptance

Maintain an inventory of every public page and published URL, including the homepage, CMS pages, listing pages and enabled detail pages. Check the HTML from an unauthenticated HTTP request without executing JavaScript. Assert a nonempty SEO title and description, an absolute canonical URL and the intended robots directive. Check Open Graph title, description, URL and absolute thumbnail URL, image alt text and the equivalent social card metadata. Fetch each distinct thumbnail without authentication and verify a successful image response.

Exercise page-level overrides and approved site defaults. Update metadata and replace a thumbnail through authorized CMS operations, then confirm the public response reflects the changes after cache invalidation. Verify that draft, disabled, private and noindex URLs are absent from the sitemap. Verify restricted utility pages carry their intended indexing directives. Check that an old published URL returns the expected redirect and the new URL resolves to its own canonical URL.
