# Public frontend mapping

## Source inventory

Audited the entries and selected source contents of `SayoBrightFuture.zip` without extracting it. The source root inside the archive is `SayoBrightFuture/design/html/`. It contains eight HTML pages, `styles.css`, `script.js`, `README.md`, seven JPEGs, and `assets/sayo.svg`. Image credits and licensing references are in the archived README. The audit is a source inspection. Visual parity and runtime behavior require browser verification during conversion.

Proposed clean paths preserve existing URL identity through legacy redirects. Here, the Pages API refers to `/api/v1/public/pages/[slug]`, the Services API to `/api/v1/public/services` and `/api/v1/public/services/[slug]`, the Settings API to `/api/v1/public/settings`, and the Menus API to `/api/v1/public/menus/[location]`. API names, field groups, and component names are planned.

| Source | Proposed path | Existing SEO thumbnail |
| --- | --- | --- |
| index.html | / | hero.jpg |
| about.html | /about | welcome.jpg |
| accommodation-support.html | /accommodation-support | accommodation.jpg |
| cleaning-services.html | /cleaning-services | cleaning.jpg |
| our-approach.html | /our-approach | approach.jpg |
| faqs.html | /faqs | comfort.jpg |
| contact.html | /contact | comfort.jpg |
| privacy.html | /privacy | comfort.jpg |

## Shared sections

| Section | Admin data and field group | API | React component |
| --- | --- | --- | --- |
| Header, branding, services dropdown, contact actions | General Settings, Brand and Business Details. Navigation Menus, header location | Settings and Menus (header) | SiteHeader and MobileNavigation |
| Footer brand, link groups, contact and business identifiers, privacy link | General Settings, Footer and Business Details. Navigation Menus, footer locations | Settings and Menus (footer locations) | SiteFooter |
| Inner-page breadcrumb, title and lead | Pages or Services, Page Intro | Pages or Services | PageIntro |
| Shared contact call to action on Home, About, both services, Approach and FAQs | General Settings, Shared Contact CTA. Pages or Services, per-template section visibility | Settings and Pages or Services | ContactCallToAction |
| Document metadata and social preview | SEO Management, per-page or per-route SEO record. General Settings, SEO Defaults | Pages or Services publish-safe SEO payload and Settings | Public metadata resolver via Next.js route metadata |
| Icons, skip link, layout wrappers and visual decoration | Component-owned UI. Brand mark and favicon come from General Settings | Settings for brand assets | SiteIcon, SkipLink and PublicLayout |

## Page sections

| Route and section | Admin data and field group | API | React component |
| --- | --- | --- | --- |
| / hero | Banners, Home Hero fields and media | /api/v1/public/banners | HomeHero |
| / quick links | Navigation Menus, home-quick-links location | Menus | QuickLinks |
| / welcome collage, lead and checklist | Pages, Home Welcome | Pages | WelcomeSection |
| / services heading and alternating service cards | Pages, Home Services Intro. Services, Service Card | Pages and Services | ServicesSection and ServiceCard |
| / why choose us, photograph and benefits | Pages, Home Benefits | Pages | BenefitsSection |
| / approach steps | Pages, Approach Steps repeater shared through an Approach page reference | Pages | ApproachSteps |
| / feature photograph and contact copy | Pages, Home Feature | Pages | HomeFeature |
| / service-area anchor and contact link | Pages, Home Service Area. General Settings, Business Details | Pages and Settings | ServiceArea |
| / FAQ intro and questions | Pages, Home FAQ Intro. FAQs, FAQ Answer | Pages and /api/v1/public/faqs | FaqSection |
| /about introduction collage, narrative and checklist | Pages, About Overview | Pages | AboutOverview |
| /about service cross-links | Pages, About Services Intro. Services, selected relationships | Pages and Services | ServiceLinks |
| Both service routes, photo, detail copy, lists and prefilled enquiry link | Services, Service Detail and Enquiry Option | Services | ServiceDetail |
| Both service routes, getting-started steps | Services, section heading and Approach page reference. Pages, Approach Steps repeater | Services and Pages | ApproachSteps |
| /our-approach benefits and photograph | Pages, Approach Benefits | Pages | BenefitsSection |
| /our-approach steps | Pages, Approach Steps repeater | Pages | ApproachSteps |
| /faqs support copy and accordion | Pages, FAQ Page Content. FAQs, FAQ Answer | Pages and /api/v1/public/faqs | FaqSection |
| /contact telephone, address and Google Maps area link | Pages, Contact Intro. General Settings, Business Details | Pages and Settings | ContactDetails |
| /contact enquiry form | Forms, Contact Form definition. Pages, Contact Form reference | GET /api/v1/public/forms/contact and POST /api/v1/public/forms/contact/submissions | EnquiryForm |
| /privacy policy copy and contact link | Pages, core rich text. General Settings, Business Details | Pages and Settings | PrivacyContent |

Each interior page also uses the shared PageIntro. The six visible FAQs are duplicated on the home and FAQ pages. Use the same FAQ records in both views. Page-specific content, photographs and links are CMS-managed. Base styling, decorative layout elements and interaction logic stay in components and CSS.

## Dependencies and behavior

- The source uses CSS variables and custom layouts, one deferred vanilla JavaScript file, inline SVG icons and local image assets. It has no Bootstrap, jQuery or carousel dependencies. Preserve its public CSS behavior while adopting Bootstrap 5 in the admin shell. Keep admin styles scoped to avoid changing public rendering.
- Fonts load from Google Fonts with system fallbacks. Fonts are DM Sans, Plus Jakarta Sans and Playfair Display italic. The Contact location card links out to Google Maps.
- Navigation toggles the mobile drawer with ARIA state, closes on a link click, Escape, outside click or media-query change, and returns focus on Escape. The services menu uses native details/summary. The FAQ accordion uses native details/summary grouped by name.
- The home page reveals selected content with IntersectionObserver at threshold 0.12 and a half-second opacity and vertical-offset animation. Button hover, service-image scaling and benefits-row transitions are CSS. Reduced-motion disables transitions, animation and smooth scrolling.
- At 70rem the header phone shortcut is hidden. At 54rem the menu collapses and the footer becomes two columns. At 42rem the hero, split sections, FAQ layout and process steps stack. At 30rem the header CTA is hidden, service cards and form fields stack and selected footer blocks span the grid. Preserve each threshold and test both sides.

## Form behavior and planned change

The Contact page is the only archived form. It has required name (100 characters), email (254), service and message (2,000), plus optional phone (35). Enumerated service values are accommodation, cleaning and general. The existing script prefills valid service query values, validates inputs and presents phone instructions because the configured data endpoint is blank. The source explicitly asks visitors to keep sensitive details out of the form. Request a Quote and the guarded thank-you route are new scope from the CMS requirements.

Connect the form to the versioned submission API, retain accessible status and field errors, keep preselection on the canonical contact page, and redirect accepted submissions to the verified thank-you route. Review the published privacy copy once storage, delivery and retention practices are confirmed.

## SEO migration and conversion

1. Capture reference screenshots and interaction behavior from the supplied HTML. Keep the archive intact and preserve layout, visual assets, anchor targets and accessibility semantics.
2. Introduce public App Router layouts and reusable section components. Use small client components for interactive navigation, form status and scroll reveal. Preserve service and FAQ behavior with native elements where possible.
3. Seed the CMS from the audited HTML and import the assets with alt text. Resolve shared sections and relationships from published data, including module visibility. Preserve old .html links through redirects, including supported query parameters such as service preselection.
4. Import the existing title, description, canonical, Open Graph title, description, image and image alt for all eight pages. Rewrite relative canonicals, OG URLs and OG images to absolute URLs using the configured public site origin. Preserve en_AU social locale and validate Organization structured data on the home page and Service structured data on both service pages. Every public indexable route, including future collections and details, needs server-rendered SEO title and description, canonical, robots and editable OG title, description and thumbnail with sensible fallbacks.
5. Verify final rendering against the archive and exercise navigation, keyboard focus, FAQs, reduced motion, form validation and routes at the project viewport matrix and breakpoint boundaries. Check response HTML metadata and that absolute social image URLs return a public image. Check that private thank-you, drafts, disabled content and missing pages are excluded from indexing and sitemap output.
