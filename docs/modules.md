# Module registry

Phase 0 design. Seed module keys and their initial order through migrations and seed scripts. Store enabled state and module configuration in MySQL. Read the registry before rendering admin navigation or exposing module routes.

| Sidebar module | Key | Planned responsibility |
| --- | --- | --- |
| Dashboard | dashboard | Summaries and links scoped to the signed-in user |
| General Settings | settings | Brand, business, localization, social links and default SEO |
| Authentication Settings | auth-settings | Authentication screen content and Superadmin security policy |
| Media Manager | media | Uploads, variants, cropping, file metadata and usage |
| Pages | pages | Public pages, page templates, revisions and previews |
| Banners / Sliders | banners | Ordered reusable promotional content |
| Blog Posts | posts | Blog entries and author workflows |
| Categories | categories | Content groupings and configured archive routes |
| Tags | tags | Content labels and configured archive routes |
| Services | services | Service listings and optional detail routes |
| Products | products | Product listings and optional detail routes |
| Testimonials | testimonials | Reusable quotes and endorsements |
| FAQs | faqs | Reusable question and answer content |
| Navigation Menus | menus | Named menus, locations and nested items |
| ACF Field Groups | field-groups | Reusable assigned field definitions and validation |
| Forms | forms | Form definitions and public submission configuration |
| Form Submissions / Leads | submissions | Submission review, status and export |
| Notifications | notifications | Inbox, unread state and preferences |
| SEO Management | seo | Editable entry and route metadata with site defaults |
| Users | users | Account listing and management |
| Roles and Permissions | permissions | Roles, permission grants and user overrides |
| Module Visibility | modules | Superadmin controls for global availability |
| Redirect Management | redirects | Explicit redirects and redirects from published URL changes |
| Audit Logs | audit-logs | Restricted administrative and authentication event history |
| My Profile | profile | Self-service identity, security and appearance |

Use field groups for page-specific sections such as process steps. Modules with public detail routes have scoped editable permalinks. Navigation sources show entries with eligible public routes. Disabled modules retain their records, disappear from navigation, deny protected operations and return HTTP 404 on their public routes. Keep an authorized administrative path available so Superadmins can re-enable modules.

## SEO ownership

General Settings supplies the site defaults. SEO Management and the relevant content editor expose authorized per-page overrides for title, description, canonical URL and robots directives, plus Open Graph title, description and thumbnail, with thumbnail alt text. Apply the same server-side resolver across the home page, listings, archives, detail pages and public utility routes with their own indexing policies. The resolver supplies social card metadata and absolute URLs for publicly accessible thumbnail assets. The publish and cache invalidation paths must update affected route metadata and sitemap entries. Keep the metadata resolver available for enabled public pages even when the SEO administration module is hidden or disabled.

See the [permission plan](permissions.md) and [SEO prompt](prompts/seo-performance.md).
