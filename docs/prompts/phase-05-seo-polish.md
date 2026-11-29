# Phase 5: SEO Engine, Polish & Verification

## Objectives
- Build unified SEO resolver in Laravel:
  - Dynamic Meta Title and Description for every public route.
  - Absolute Canonical URL.
  - Open Graph tags (`og:title`, `og:description`, `og:image`, `og:url`, `og:site_name`, `og:locale`).
  - Schema.org Organization and LocalBusiness JSON-LD markup with ABN/ACN and Caroline Springs address.
- Create dynamic `robots.txt` and `sitemap.xml` routes.
- Verify responsive layout across all viewports (320px, 375px, 768px, 1024px, 1440px).
- Verify performance and security headers.

## Acceptance Criteria
- Valid HTML5 output on all public routes.
- Social sharing preview tags are present with absolute image URLs.
- `sitemap.xml` lists all published routes.
- All acceptance checks pass and `docs/handover.md` is updated.
