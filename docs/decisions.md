# Architecture decisions

These Phase 0 decisions define the implementation baseline and will be updated when implementation or validation changes the approach.

| Decision | Rationale |
| --- | --- |
| Use one Next.js application for the public site, admin and versioned API. | Shared services keep visibility and validation consistent and simplify local setup. |
| Keep public and admin routes in separate layouts. | The public layout preserves the existing frontend and the admin layout keeps navigation and preferences across transitions. |
| Preserve the source HTML archive and use it as the conversion baseline. | Route, interaction and viewport comparisons can be traced to the supplied frontend. |
| Use route and content-level SEO overrides with site-wide defaults. | Every public page needs complete, crawler-readable metadata and a social thumbnail, including pages without an individual content record. |
| Resolve metadata server-side using a configured site origin. | Crawlers receive canonical URLs and social image links with the page response. |
| Use versioned MySQL migrations and isolated test databases. | Schema changes are reproducible and destructive tests cannot affect development records. |
| Store editor field definitions and values separately. | Field changes and content revisions can be managed without coupling each page template to one schema shape. |
| Store auth and authorization decisions on the server. | API, page and mutation entry points enforce the same user, ownership and module rules. |
| Gate optional dependencies by actual use. | Keep the initial setup lean. Evaluate Auth.js, TipTap, dnd-kit, Sharp, Zod, Vitest and Playwright when their modules begin. |

## Assumptions to confirm during implementation

- Public URLs should preserve existing addressability once the legacy route inventory and deployment URL are confirmed.
- Production hosting, media provider and email delivery service can be selected in later phases. Their configuration stays outside the frontend bundle.
- The final social thumbnail will come from the media library or a verified site-wide default managed in General Settings.
