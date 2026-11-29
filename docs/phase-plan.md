# Implementation phase plan

Each phase requires an updated handover and evidence for applicable database, API, authorization, validation, responsive and runtime checks.

| Phase | Scope | Acceptance evidence |
| --- | --- | --- |
| 0 | Audit, frontend map, architecture and data plan | Inventory and mapping reconcile with archive. Runtime prerequisites checked and blockers recorded. Docs links resolve. |
| 1 | Next.js, Bootstrap, MySQL 8, migrations and admin shell | Build and startup pass. App account connects to MySQL 8. Migrations run twice on disposable database. Shell verified on mobile and desktop. |
| 2 | Authentication, RBAC and ten development users | Login, registration, verification, reset, OAuth, sessions, audit and denied-access tests pass. Final active Superadmin is protected. |
| 3 | Dashboard, profile, themes and notifications | Persistent shell, theme changes, unread state and profile work across viewports. |
| 4 | Registry and reusable CRUD | Status transitions, revisions, ownership, ordering, pagination and module gating verified. |
| 5 | Custom fields | Assignments, nested values, conditional logic, definition changes and validation verified. |
| 6 | Media | Upload rejection, WebP variants, cropping, selectors and usage handling verified. |
| 7 | Settings and appearance | General and auth settings, preferences, nested menus and public rendering verified. |
| 8 | Content modules | Enabled content types have validated workflows. Plan and persist page-level SEO and social metadata. |
| 9 | Forms and leads | Validation, spam controls, persistence, export, alerts and expiring thank-you access verified. |
| 10 | Frontend conversion | Match archived designs, interactions and responsive behavior. Every public route renders SEO and Open Graph metadata. |
| 11 | SEO and optimization | Test SEO title, description, canonical, robots, OG title, description and thumbnail for every route, including overrides, fallbacks and cache invalidation. Verify sitemap, redirects and status codes. |
| 12 | Testing and security | Run automated and manual coverage for permissions, forms, upload handling, layout and all public metadata. |
| 13 | Production preparation | Rehearse deployment, disposable migration and backup restoration. Verify secret setup and absence of dev credentials. |
