# PART 20 — PERFORMANCE AND SKELETON LOADING

Implement:

- Server-side rendering where appropriate
- Streaming where useful
- Component-level loading states
- Skeleton placeholders
- Request caching
- Cache invalidation
- Optimized images
- Lazy loading
- Database indexes
- Efficient queries
- Pagination
- Error boundaries

Do not block the entire page while waiting for unrelated API requests.

Example:

If the header and hero data have loaded, show them.

If testimonials are still loading, show a skeleton only for the testimonial section.

Remove each skeleton when its corresponding data loads.

Avoid layout shifts.

After content updates, invalidate the relevant cache so published frontend changes become visible.

---


# PART 21 — SEO AND REDIRECTS

Implement:

- Editable SEO title
- Meta description
- Canonical URL
- Open Graph image
- Robots directives
- Dynamic sitemap
- robots.txt
- Structured data where appropriate
- Editable slugs
- 301 redirects
- 404 handling

Use an attractive custom 404 page.

Disabled modules and nonexistent public pages must use correct 404 behavior.

Avoid duplicate public URLs.

---


## Required metadata on every public page

Use CMS-managed SEO title, description, canonical URL and robots directives on every public page, including landing, listing and enabled detail routes. Render Open Graph title, description, URL and an absolute public thumbnail URL with alt text, plus equivalent social card metadata. Resolve route-specific overrides first, then page content and approved site defaults. Verify the initial HTML response and thumbnail access without a session, and exclude private, draft, disabled and noindex routes from the sitemap. Give utility pages explicit indexing rules.