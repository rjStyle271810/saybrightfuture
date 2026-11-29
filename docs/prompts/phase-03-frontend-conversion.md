# Phase 3: Frontend Conversion from SayoBrightFuture.zip

## Objectives
- Convert the 7 HTML pages from `SayoBrightFuture.zip` into reusable Laravel Blade views:
  1. `index.html` -> `resources/views/frontend/home.blade.php` (Route: `/`)
  2. `about.html` -> `resources/views/frontend/about.blade.php` (Route: `/about`)
  3. `accommodation-support.html` -> `resources/views/frontend/accommodation.blade.php` (Route: `/services/accommodation-support`)
  4. `cleaning-services.html` -> `resources/views/frontend/cleaning.blade.php` (Route: `/services/cleaning`)
  5. `our-approach.html` -> `resources/views/frontend/approach.blade.php` (Route: `/our-approach`)
  6. `faqs.html` -> `resources/views/frontend/faqs.blade.php` (Route: `/faqs`)
  7. `contact.html` -> `resources/views/frontend/contact.blade.php` (Route: `/contact`)
  8. `privacy.html` -> `resources/views/frontend/privacy.blade.php` (Route: `/privacy`)
- Create shared layout `resources/views/frontend/layout.blade.php` containing:
  - Header with exact brand mark SVG, main navigation, phone number link, and mobile toggle drawer.
  - Quick action strip with services links.
  - Footer with four-column grid, ABN/ACN identifiers, copyright, and location.
- Place all styles (`styles.css`), scripts (`script.js`), and images (`assets/*`) in `public/assets/`.
- Ensure exact typography, color scheme (`--ink: #143e38`, `--lime: #dce995`, etc.), responsive layout and animations are 100% preserved.

## Acceptance Criteria
- Every public page matches the visual design of the original HTML.
- Mobile menu drawer functions smoothly on small viewports.
- Navigation links route between pages correctly.
