# PART 17 — FRONTEND CONVERSION

I will provide my existing HTML frontend.

Before changing it:

1. Inspect the project files.
2. Identify every page.
3. Identify reusable sections.
4. Identify JavaScript dependencies.
5. Identify forms.
6. Identify responsive breakpoints.
7. Identify animations.
8. Identify static and dynamic content.
9. Create /docs/frontend-mapping.md.
10. Propose the conversion plan.

Convert HTML into reusable React components.

Preserve the existing design as closely as possible.

Do not redesign the frontend without approval.

Use Next.js routing and server rendering appropriately.

Retain existing Bootstrap-based behavior where compatible.

Use Swiper, Slick, Owl Carousel, jQuery or AOS only where actually required.

Avoid unnecessary duplicate slider libraries.

Handle jQuery plugins safely in client components and clean up event handlers.

All dynamic content must come from the database through appropriate APIs or server-side data access.

Do not hardcode CMS-managed content.

---


# PART 18 — RESPONSIVE REQUIREMENTS

Support:

- Desktop
- Laptop
- Tablet
- Mobile
- Portrait orientation
- Landscape orientation
- Device rotation
- Narrow browser windows

No overlapping elements.

No broken layouts.

No unwanted horizontal scrolling.

No clipped controls.

No unreadable tables.

Use responsive grids, appropriate breakpoints and touch-friendly interactions.

For mobile admin tables, use accessible horizontal scrolling or responsive alternative layouts.

Test common viewport widths including:

- 320px
- 375px
- 390px
- 768px
- 1024px
- 1280px
- 1440px
- 1920px

Also test device rotation.

---

