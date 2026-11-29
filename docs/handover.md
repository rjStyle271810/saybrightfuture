# Sayo Bright Future CMS Handover

Updated: 2026-11-30

## Latest Milestone

- **Gallery Page (Fancybox), Service Overview Swiper, Inquiry Popup Modal, Separate Leads, Dynamic SMTP & Dynamic Copyright Menu**:
  - **Gallery Page (`/gallery`)**: Created `FrontendController::gallery()`, `resources/views/frontend/gallery.blade.php`, seeded `Gallery` page, and integrated Fancybox v5 lightbox (`data-fancybox="gallery"`) with category filter pills.
  - **Service Single Page**: Updated `resources/views/frontend/service-detail.blade.php` so the overview media column renders a draggable Swiper carousel when gallery images exist (falling back to the single thumbnail), and replaced the enquiry link with a popup trigger (`data-open-inquiry-modal data-service-slug="..."`) that pre-selects the current service.
  - **Get In Touch Modal & Separate Leads**: Created `resources/views/frontend/partials/inquiry-modal.blade.php` (split brand/form modal), wired header "Get in Touch" CTA and service buttons to open it, added `form_name` column to `inquiries` (`2026_11_30_003000_add_form_name_to_inquiries_table.php`), and updated `Admin\InquiryController::index()` to group leads separately into `Contact Form` and `Get In Touch Form`.
  - **AJAX Submit, Spinner Loader & Thank-You Redirect**: Updated `public/frontend/assets/js/script.js` and `FrontendController::submitEnquiry()` so both forms submit via AJAX, disable the submit button with a CSS spinner loader (`.is-loading` / `.is-submitting`) to prevent double-clicks, display errors inline on failure, and redirect to `/thank-you` on success.
  - **Dynamic SMTP Module**: Added `smtp_settings` table (`2026_11_30_003100_create_smtp_settings_table.php`), `App\Models\SmtpSetting` (encrypted password + `applyConfig()`), `Admin\SmtpController` (save + send test email), `resources/views/admin/smtp/index.blade.php`, `smtp` module in `ModuleManager`, sidebar link, and `AppServiceProvider::boot()` mail config override.
  - **Dynamic Footer Copyright Menu**: Added `footer_copyright` menu location in `AppServiceProvider`, `MenuController`/`menus/index.blade.php`, and `footer.blade.php`, and seeded `Footer Copyright` menu (`Privacy Policy`, `Blog`, `Staff Portal`).
  - **Verification**: `php artisan view:cache`, `php artisan test tests/Feature/CmsAndAdminTest.php` (6 passed, 41 assertions), and HTTP 200 smoke checks for `/gallery`, `/services/accommodation-support`, `/faqs`, `/contact`, `/thank-you`, and `/admin/smtp`.

- **FAQs Page Redesign with Pagination & Contact Page Redesign**:
  - **FAQs Pagination**: Updated `FrontendController::faqs()` to use `Faq::published()->orderBy('sort_order')->paginate(8)` instead of `->get()`. FAQs now paginate at 8 per page with Previous/Next navigation and page numbers.
  - **FAQs UI Overhaul**: Redesigned accordion with numbered card-style items (rounded borders, hover shadows, animated open/close), numbered badges (sage→ink transition on open), rotating SVG plus/cross toggle, slide-in answer animation, sticky sidebar with pagination summary ("Showing X–Y of Z questions").
  - **Contact Page Redesign**: Complete visual redesign with trust strip (Secure & Encrypted, Response within 24h, No Obligation), icon-based info cards (Phone, Email, Address, Service Area) in 2-column grid, office hours card, and Google Maps embed.
  - **Dynamic Services Dropdown**: Contact form now pulls all 20 published services dynamically from the database instead of 3 hardcoded options. `FrontendController::contact()` passes `$services` to view.
  - **Modern Form Styling**: New form design with paper-toned backgrounds, focus rings, placeholder text, label abbreviations for required fields, send icon on submit button, and styled alert messages (success/error).
  - **CSS**: ~300 lines of new/replaced CSS in `styles.css` covering `.faq-cards`, `.faq-card`, `.faq-num`, `.faq-toggle`, `.contact-trust-strip`, `.trust-badges`, `.contact-modern-layout`, `.contact-info-card`, `.contact-info-icon`, `.contact-hours`, `.contact-form-modern`, `.form-alert`, `.contact-map-frame`, plus responsive breakpoints.
  - **Files Modified**: `app/Http/Controllers/FrontendController.php` (lines 96-118), `resources/views/frontend/faqs.blade.php` (full rewrite), `resources/views/frontend/contact.blade.php` (full rewrite), `public/frontend/assets/css/styles.css` (~300 lines replaced/added).
  - **Tests**: 6 passed (41 assertions), `view:cache` clean.
  - **Banner Slider**: Replaced bottom counter/pause bar with hover-only left/right navigation arrows ([home-banners.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/home-banners.blade.php), [styles.css](file:///d:/wamp64/www/saybrightfuture-laravel/public/assets/styles.css)), disabled `autoHeight` for consistent slider height ([home-banner.js](file:///d:/wamp64/www/saybrightfuture-laravel/public/js/home-banner.js)), and seeded `highlight_text` for all 3 banners ([CleanWpAcfSeeder.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/seeders/CleanWpAcfSeeder.php)).
  - **Home Page ACF Tabs**: Replaced `Hero`, `Why Choose Us`, and `FAQ` fields in `Home Page Section` with `message` fields pointing to **Banners** and **General Settings** ([CleanWpAcfSeeder.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/seeders/CleanWpAcfSeeder.php), [home-faqs.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/home-faqs.blade.php)).
  - **Trending Homepage Filter (`is_trending`)**: Added [2026_11_25_170000_add_is_trending_to_content_tables.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/migrations/2026_11_25_170000_add_is_trending_to_content_tables.php), `Trending (Show on Homepage)` checkbox in [publish-dates.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/partials/publish-dates.blade.php), controller persistence, and homepage filtering in [FrontendController.php](file:///d:/wamp64/www/saybrightfuture-laravel/app/Http/Controllers/FrontendController.php).
  - **Link `target="_blank"`, Repeater Confirmation & Unsaved Changes Modal**: Preserved `target` in [LinkField.php](file:///d:/wamp64/www/saybrightfuture-laravel/app/Support/LinkField.php) and [field-control.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/acf/field-control.blade.php), added confirmation prompt on repeater row removal in [metabox.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/acf/metabox.blade.php), and fixed baseline dirty-state detection + 2-button (`Stay Here` / `Discard & Exit`) modal + new-post auto-draft in [modals.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/partials/modals.blade.php).

- **Banners, General Settings Why Choose Us, Pre-filled Home ACF & Bulk Actions**:
  - **Banners Seeded**: Ran [HomepageBannerSeeder.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/seeders/HomepageBannerSeeder.php) and [BannerAcfSeeder.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/seeders/BannerAcfSeeder.php) so `/admin/banners` and the homepage hero slider are populated from MySQL.
  - **Why Choose Us in General Settings**: Moved `why_highlights` repeater into `General Settings -> Why Choose Us` in [CleanWpAcfSeeder.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/seeders/CleanWpAcfSeeder.php) and removed `why_choose_highlights` from `Home Page Section -> Hero`.
  - **Zero Hardcoded Fallbacks & Pre-filled Values**: Added `seedDefaultValues()` in [CleanWpAcfSeeder.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/seeders/CleanWpAcfSeeder.php) to pre-fill all **General Settings** and **Home Page** ACF fields in `acf_field_values`, and updated [home.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/home.blade.php) to render directly from saved ACF / Options data without static fallback copy.
  - **Bulk Actions & Live Filter Across Listings**: Added `POST /admin/content/{module}/bulk-action` in [web.php](file:///d:/wamp64/www/saybrightfuture-laravel/routes/web.php) and `bulkAction()` in [SectionPostController.php](file:///d:/wamp64/www/saybrightfuture-laravel/app/Http/Controllers/Admin/SectionPostController.php), plus checkboxes, Bulk Actions dropdown (`Set to Published`, `Move to Draft`, `Move to Trash`, `Restore`, `Delete Permanently`), and live title filter in [cms-post-table.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/partials/cms-post-table.blade.php).
  - **Verification**: Ran `AcfTest`, `CmsAndAdminTest`, `CmsSectionEditorTest`, `FrontendLayoutComponentTest`, and `WpAcfProFeaturesTest` — **27 passed, 339 assertions, 0 failures**.

- **Title-Only Structured Pages & Page-Wise ACF Field Groups**:
  - Updated [cms-content-editor.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/partials/cms-content-editor.blade.php) so structured pages (`home`, `about`, `our-approach`, `contact`, `faqs`) display **Title & Permalink only** at the top (hiding the redundant WYSIWYG Content box while preserving the `content` field for `default`/`privacy` pages and Services), removed old `$sharedSections` clutter tabs, and set each page's ACF Field Group tab active by default alongside `SEO & Social Media`.
  - Replaced the generic `Page Intro Eyebrow` group with dedicated **page-wise ACF Field Groups** in [CleanWpAcfSeeder.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/seeders/CleanWpAcfSeeder.php): **About Page Section**, **Our Approach Page Section**, **Contact Page Section**, and **FAQs Page Section**.
  - Wired [about.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/about.blade.php), [approach.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/approach.blade.php), [contact.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/contact.blade.php), and [faqs.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/faqs.blade.php) dynamically to their ACF fields with clean fallbacks.
  - Cleaned leftover `Test Page` from MySQL and verified with `CmsSectionEditorTest` (5 passed, 75 assertions) and the full ACF/CMS/Layout/SEO suite.

- **Clean Pages & Step 1: Full Dynamic Home Page**:
  - Removed all leftover test pages from MySQL (`pages` table now contains only the 8 real site pages).
  - Expanded **Home Page Section** ACF Field Group in [CleanWpAcfSeeder.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/seeders/CleanWpAcfSeeder.php) with 7 horizontal tabs: `Hero`, `Quick Strip`, `Welcome`, `Services`, `Feature Banner`, `Service Area`, and `Testimonials`.
  - Wired all Home Page sections dynamically in [home.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/home.blade.php) using `get_field(..., $page)` with full fallback defaults.
  - Verified with `AcfTest`, `CmsAndAdminTest`, `FrontendLayoutComponentTest`, and `TaxonomyAcfTest`: **22 passed, 247 assertions, 0 errors**.

- **Clean ACF Reset, 3 Options Pages & Advanced Field Controls**:
  - **Reset & Clean 1-by-1 Seeding ([CleanWpAcfSeeder.php](file:///d:/wamp64/www/saybrightfuture-laravel/database/seeders/CleanWpAcfSeeder.php))**:
    - Cleared all old/cluttered ACF field groups and reset `acf_options_pages` to 3 ordered Options Pages: **General Settings** (`sort_order: 1`), **SEO Settings** (`sort_order: 2`), and **Function Settings** (`sort_order: 3`).
    - Seeded 5 clean, focused ACF Field Groups (51 fields total): `General Settings` (with `Header`, `Information`, `Social`, and `Default SEO` tabs), `Home Page Section`, `Hero Banner Fields`, `Service Details`, and `Page Intro Eyebrow`.
  - **Nested Tabs inside Group Fields & Repeater Unique-Select Disabling**:
    - Added nested horizontal Bootstrap tabs inside `Group` fields in [field-control.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/acf/field-control.blade.php) (`Info | Map | Footer` inside `Company Information`).
    - Added `Unique Choices` option on `select` fields in [builder.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/acf/builder.blade.php) and live option disabling (`acfSyncRepeaterUniqueSelects`) in [metabox.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/acf/metabox.blade.php) so already-selected social icons (e.g., Facebook, Instagram) are disabled in subsequent repeater rows.
  - **Frontend Global Options Wiring**:
    - Wired `header_logo`, `site_favicon`, `header_cta_button`, `header_announcement_bar`, `company_information` (`Info`, `Footer`), `social_follow` repeater, and `default_meta_*` SEO fallbacks into [header.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/partials/header.blade.php), [footer.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/partials/footer.blade.php), and [layout.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/layout.blade.php).
  - **Verification**:
    - Full test suite passed: **30 passed, 323 assertions, 0 errors**.

- **WordPress ACF Pro Experience (Appearance-Themed)**:
  - **Field Groups List (`admin/acf`)**:
    - Implemented WordPress ACF Pro table layout with `All | Active | Inactive | Trash` status tabs, search, bulk actions (`Activate`, `Deactivate`, `Move to Trash`, `Restore`, `Delete Permanently`), `Duplicate` action, Description, Key, Location badges, and Fields count. Removed `Local JSON` column and unused top navigation links per user screenshots.
  - **Field Group Builder ([builder.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/acf/builder.blade.php))**:
    - Added `# | Label | Name | Type` accordion table with `Edit | Duplicate | Delete` row actions and 4 WordPress ACF tabs per field: `General` (with `Browse Fields` modal and nested `Sub Fields` builder for `Group` and `Repeater`), `Validation`, `Presentation` (Instructions + Wrapper `width %`, `class`, `id`), and `Conditional Logic` (`&&` / `||` rule groups).
    - Added 3-tab bottom Settings card (`Location Rules`, `Presentation`, `Group Settings`) with focused location params (`Page`, `Page Template`, `Post Type`, `Taxonomy`, `Options Page`), `and` (`&&`) + `Add rule group` (`||`) operators, and inline `+ Add New Options Page` modal.
  - **Multiple Options Pages (`acf_options_pages`)**:
    - Created `acf_options_pages` migration and [AcfOptionsPage.php](file:///d:/wamp64/www/saybrightfuture-laravel/app/Models/AcfOptionsPage.php), upgraded [OptionsController.php](file:///d:/wamp64/www/saybrightfuture-laravel/app/Http/Controllers/Admin/OptionsController.php) and [admin/options/index.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/options/index.blade.php) to manage multiple custom Options Pages with global frontend access.
  - **Metabox Rendering**:
    - Added real-time JavaScript Conditional Logic evaluator, Wrapper width/class/id support, `Group` field nested sub-fields rendering, and WordPress-style `Insert/edit link` modal (`/admin/acf-link-search`) in [metabox.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/acf/metabox.blade.php), [field-wrapper.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/acf/field-wrapper.blade.php), and [field-control.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/acf/field-control.blade.php).
  - **Verification**:
    - Added [WpAcfProFeaturesTest.php](file:///d:/wamp64/www/saybrightfuture-laravel/tests/Feature/WpAcfProFeaturesTest.php); 23 tests (265 assertions) passed across all ACF, Taxonomy, Options, and Layout suites.

- **Dynamic Blade Component Architecture for Header & Footer (Zero Static HTML)**:
  - Extracted modular dynamic Blade components/partials for frontend layout:
    - [resources/views/frontend/partials/header.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/partials/header.blade.php) and `<x-frontend.header />`.
    - [resources/views/frontend/partials/footer.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/partials/footer.blade.php) and `<x-frontend.footer />`.
  - Refactored [resources/views/frontend/layout.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/frontend/layout.blade.php) to compose dynamic `@include('frontend.partials.header')` and `@include('frontend.partials.footer')` around `@yield('content')`.
  - Guaranteed 100% PHP Blade (`.blade.php`) templates with zero static `.html` files in views. All pages extend the unified layout and only provide their specific page content.
  - Added [FrontendLayoutComponentTest.php](file:///d:/wamp64/www/saybrightfuture-laravel/tests/Feature/FrontendLayoutComponentTest.php) testing all 9 public frontend routes (63 assertions, all passing).

- **ACF FAQs as First-Class Post Type**:
  - Added `faqs` to ACF Field Group Location Rules dropdown across `create.blade.php` and `edit.blade.php`.
  - Updated `AcfFieldGroup::matchesEntity` to normalize and match `faqs` and `faq`.
  - Added `\App\Traits\HasCustomFields` to `App\Models\Faq`.
  - Enhanced `FaqController` (`create`, `edit`, `store`, `update`) with full ACF metabox support and `sync_custom_fields()`.
  - Rendered `@include('admin.acf.metabox')` in `resources/views/admin/faqs/edit.blade.php` and `create.blade.php`.

- **Unified Taxonomy (Category & Tags) ACF Custom Fields Engine**:
  - Added `taxonomy` support to ACF Location Rules builder with options for All, Categories, Tags, Blog Categories, Service Categories, FAQ Categories, and Blog Tags.
  - Added `terms` table migration (`database/migrations/2026_11_24_237000_create_terms_table.php`) and `Term` model with `HasCustomFields`.
  - Created `TermController` with full 2-column management UI (`admin/terms`) and edit screen (`admin/terms/{term}/edit`) with ACF custom fields metabox rendering and saving.
  - Added "Categories & Tags" link in the admin sidebar under Content Architecture.

- **ACF Global Options Page & Global Data Layer**:
  - Added `options_page` to ACF Location Rules builder with presets for Global Options, Header Options, Footer Options, Company Info.
  - Updated `AcfFieldGroup::matchesEntity` to evaluate `param === 'options_page'`.
  - Created `OptionsController` (`admin/options` GET/POST) with auto-creation of default Global Theme Options field group if empty.
  - Created `resources/views/admin/options/index.blade.php` with Apex Shadcn / Vuexy styling, top action buttons, and ACF metabox.
  - Added "Options Page" link in the admin sidebar under Custom Fields.
  - Enhanced `app/helpers.php` with:
    - `get_field($name, 'option')` / `get_field($name, 'options')` reading from `AcfFieldValue` (entity_type='option', entity_id=0) with fallback to `Setting::get()`.
    - `option_field($name, $default)` and `the_option_field($name, $default)`.
    - `acf_option($name, $default)` alias.
    - `get_taxonomy_field($term, $fieldName, $default)`.
    - `get_field($name, 'term_123')` and `get_field($name, 'category_123')`.
  - Added global view composer in `AppServiceProvider.php` sharing `$site_options` to all views.
  - Added comprehensive documentation and modal walkthroughs in `admin/documentation`.
  - Verified with 18 automated feature tests passing with 167 assertions (`AcfTest`, `AcfFaqIntegrationTest`, `TaxonomyAcfTest`, `FaqTaxonomyGlobalOptionsTest`).

- Complete Unified Taxonomy (Category & Tags) Engine with ACF Custom Fields Integration:
  - Added `taxonomy` support to ACF Field Group Location Rules builder (`create.blade.php` and `edit.blade.php`):
    - Param: `Taxonomy (Category / Tag)`.
    - Values: `all` (All Categories & Tags), `category` (All Categories), `tag` (All Tags), `blog_category`, `service_category`, `faq_category`, `blog_tag`.
    - Real-time `handleParamChange()` JS handling and initial rule edit state preservation.
  - Added taxonomy rule evaluation to `AcfFieldGroup::matchesEntity($entity, $postType)`:
    - Matches `Term` instances and taxonomy attributes directly or via wildcard (`all`, `category`, `tag`), with full support for equality `==` and inequality `!=`.
  - Created `terms` migration (`database/migrations/2026_11_24_237000_create_terms_table.php`):
    - Columns: `id`, `name`, `slug`, `taxonomy`, `description`, `parent_id`, `count`, `timestamps`, `softDeletes`.
    - Pre-seeded with complete default categories and tags across Blog, Services, and FAQs.
  - Created `App\Models\Term` with `HasFactory`, `SoftDeletes`, and `\App\Traits\HasCustomFields`:
    - Full support for `$term->get_field()`, `$term->update_field()`, and `$term->sync_custom_fields()`.
    - Query scopes: `scopeTaxonomy($query, $tax)`.
    - Relations: `parent()`, `children()`.
    - Accessors: `taxonomy_label`, `taxonomy_badge_class`.
  - Built unified Taxonomy Controller (`App\Http\Controllers\Admin\TermController`):
    - `index` / `indexTaxonomy`: Filter tabs (All, Blog Categories, Service Categories, FAQ Categories, Blog Tags), search bar, and 2-column layout (Add New Term form on left, table with counts on right).
    - `store`: Validates inputs, creates term with auto-slugification and unique taxonomy-slug handling, syncs ACF custom fields.
    - `edit`: Evaluates matching ACF Field Groups for the term and renders them via `admin.acf.metabox`.
    - `update`: Updates term details and syncs ACF custom field values (`sync_custom_fields`).
    - `destroy`: Safely deletes terms.
  - Built Views (`resources/views/admin/terms/index.blade.php` and `resources/views/admin/terms/edit.blade.php`):
    - Apex Shadcn & Vuexy theme design.
    - Full ACF metabox integration and shared Media Library modal support.
  - Added "Categories & Tags" under `CONTENT ARCHITECTURE` in the Admin Sidebar (`resources/views/layouts/admin.blade.php`).
  - Updated `resources/views/admin/services/categories.blade.php` to link to the Taxonomy Engine with ACF support.
  - Created automated test suite `tests/Feature/TaxonomyAcfTest.php`:
    - 7 comprehensive tests passing 100% (36 assertions) covering index, taxonomy filtering, store, ACF location matching, metabox rendering, custom field value saving & retrieval via `get_field()`, and deletion.

## Previous Milestone

- Removed Categories and Tags from the main left column of the blog post editor. Placed both in the right sidebar as separate draggable cards (`data-editor-panel="categories"` and `data-editor-panel="tags"`), retaining order persistence via localStorage, pointer drag, and Alt+Up/Down shortcuts.
- Created WordPress-style Categories sidebar card with All Categories / Most Used tabs, category checklist, and inline AJAX "+ Add Category" quick-add.
- Created WordPress-style Tags sidebar card with text input, Add button, visual removable tag pills, comma separator helper, and "Choose from the most used tags" cloud.
- Created migration and Eloquent models for `BlogCategory` and `BlogTag`, automatically syncing tags entered on articles.
- Built Blog Tags management screen (`/admin/blog/tags`) matching the reference UI: Add Tag form on the left (Name, Slug, Description) and table on the right with Name, Description, SEO bullets, Slug, and a clickable Count column linking to `/admin/blog?tag={slug}` to list specific posts with that tag.
- Built Blog Categories management screen (`/admin/blog/categories`) featuring a 50/50 side-by-side card area for Banner Image and Thumbnail Image connected to the Media Library picker, plus 5 quick category suggestions with 1-click creation.
- Upgraded Admin sidebar Blog item into a collapsible submenu with All Articles, Add New Article, Categories, and Tags. Added active filter badges and clear filter buttons to the articles listing.
- Full test suite passed: 74 tests, 857 assertions.

## Previous Milestone

- Complete WordPress ACF Pro Custom Fields Suite: implemented all 25+ requested field types across 7 semantic categories (Basic, Choice, Content & Media, Relational, Advanced & Pickers, Layout, and Modular):
  - Text & Text Area (`text`, `textarea`)
  - Number & Range (`number`, `range` with live slider badge)
  - Email, URL & Password (`email`, `url`, `password` with eye toggle)
  - Image & File (`image`, `file` with document badge, filename, change, download link, and remove)
  - WYSIWYG Editor & oEmbed (`wysiwyg` rich toolbar and `oembed` responsive 16:9 iframe embed preview for YouTube/Vimeo)
  - Gallery (`gallery` thumbnail grid, Media Library picker integration, remove buttons, HTML5 drag-and-drop reordering)
  - Choice inputs (`select` single/multiple, `checkbox` array, `radio`, `button_group` segmented pills, and `boolean` toggle switch)
  - Relational (`link` with Title, URL, and `_blank` target; `page_link` with CMS Pages and Services permalink selector)
  - Advanced Pickers (`google_map` with address/lat/lng/zoom and map view link, `date_picker`, `time_picker`, `date_time_picker`, `color_picker` hex & swatch)
  - Layout & Modular (`group`, `accordion`, `tab`, `message`, `repeater` rows with dynamic indexing, and `flexible_content` modular layout builder)
- Global ACF Helper Functions (`app/helpers.php`):
  - `get_field()`, `the_field()`, `get_oembed()`, `the_oembed()`, `get_gallery()`, `get_flexible_content()`, `have_rows()`, `get_sub_field()`.
- Centralized Registry & Helpers (`app/Services/AcfFieldManager.php`):
  - Manages definitions, parsing choices, responsive embed generation, and input sanitization.
- Schema Builder Views (`create.blade.php`, `edit.blade.php`):
  - 7 semantic `<optgroup>`s, dynamic options system for choices, min/max/step, allowed file types, message bodies, and date formats.
- Complete Test Suite:
  - 74 automated tests with 857 assertions passing 100% across the full application (`AcfAllFieldTypesTest`, `AcfSerializationTest`, `AcfFieldManagerTest`, `AcfTest`, `CmsSectionEditorTest`, `BlogAndPermalinkTest`, `VuexyThemeAndAuthTest`, etc.).

- Complete WordPress ACF Pro Custom Fields Suite: implemented all 25+ requested field types across 7 semantic categories (Basic, Choice, Content & Media, Relational, Advanced & Pickers, Layout, and Modular):
  - Text & Text Area (`text`, `textarea`)
  - Number & Range (`number`, `range` with live slider badge)
  - Email, URL & Password (`email`, `url`, `password` with eye toggle)
  - Image & File (`image`, `file` with document badge, filename, change, download link, and remove)
  - WYSIWYG Editor & oEmbed (`wysiwyg` rich toolbar and `oembed` responsive 16:9 iframe embed preview for YouTube/Vimeo)
  - Gallery (`gallery` thumbnail grid, Media Library picker integration, remove buttons, HTML5 drag-and-drop reordering)
  - Choice inputs (`select` single/multiple, `checkbox` array, `radio`, `button_group` segmented pills, and `boolean` toggle switch)
  - Relational (`link` with Title, URL, and `_blank` target; `page_link` with CMS Pages and Services permalink selector)
  - Advanced Pickers (`google_map` with address/lat/lng/zoom and map view link, `date_picker`, `time_picker`, `date_time_picker`, `color_picker` hex & swatch)
  - Layout & Modular (`group`, `accordion`, `tab`, `message`, `repeater` rows with dynamic indexing, and `flexible_content` modular layout builder)
- Global ACF Helper Functions (`app/helpers.php`):
  - `get_field()`, `the_field()`, `get_oembed()`, `the_oembed()`, `get_gallery()`, `get_flexible_content()`, `have_rows()`, `get_sub_field()`.
- Centralized Registry & Helpers (`app/Services/AcfFieldManager.php`):
  - Manages definitions, parsing choices, responsive embed generation, and input sanitization.
- Schema Builder Views (`create.blade.php`, `edit.blade.php`):
  - 7 semantic `<optgroup>`s, dynamic options system for choices, min/max/step, allowed file types, message bodies, and date formats.
- Complete Test Suite:
  - 74 automated tests with 857 assertions passing 100% across the full application (`AcfAllFieldTypesTest`, `AcfSerializationTest`, `AcfFieldManagerTest`, `AcfTest`, `CmsSectionEditorTest`, `BlogAndPermalinkTest`, `VuexyThemeAndAuthTest`, etc.).

- Added an ACF Link field type and converted homepage banner highlight text, primary/secondary buttons, and image captions to banner-specific ACF fields. Existing banner values are migrated by `BannerAcfSeeder`; captions now overlay the top of the image, and the duplicate banner image-alt input is removed.
- Added an â€œOpen full attachment detailsâ€� link from the image picker to the selected media record, where its preview and alternative text can be edited. The frontend continues to use the media library alt text.
- Applied the pending section-post highlight-text migration and seeded the banner ACF schema on the local MySQL database. Focused ACF, banner, and media checks passed: 14 tests, 105 assertions.
- Fixed the banner caption stacking order so it visibly overlays the image at the top; confirmed in the local homepage browser view.

- Replaced the fixed Our Process fields with a title/content repeater. Existing numbered settings populate the initial rows, and the homepage respects the saved row list, including an empty list. Four focused tests passed with 59 assertions.

- Added Blog articles, Blog and FAQ landing pages, and Blog categories to Navigation Menus screen options and item sources. Menu checkboxes use the saved admin theme. Three focused menu tests passed with 24 assertions.

- Mapped Bootstrap dropdown hover and pressed colors to the selected admin theme, including Quick Action.

- Switched Social appearance to a compact side-by-side preview and removed the separate X appearance panel. The site continues to generate X tags from shared social settings. Existing X overrides stay available in a collapsed control. Three focused SEO tests passed with 41 assertions.

- Replaced the homepage banner switcher with locally hosted Swiper 12 and Font Awesome 6 controls. Multiple banners use a 650 ms transition and swipe navigation. Confirmed navigation, pause, transition speed, and reduced-motion behavior in Chrome.

- Added three published homepage banners to local MySQL using distinct existing site photos, content, and links. Added seven-second rotation with Pause/Play and reduced-motion support. Confirmed the local homepage renders all three slide records and all three images return HTTP 200.

- Added an editable slug with a fixed URL prefix to the full Page and Service editors. Existing Page and Service URLs still redirect after a rename, and the homepage stays fixed.
- Removed the generic page eyebrow input. Added section-level ACF Eyebrow fields for the Home welcome, services, and service area sections, plus About and Approach intros. Existing eyebrow text remains the fallback.
- Unified non-editor image fields with a drag-to-upload empty state and a white remove cross plus a Remove image link on selected images. The shared picker still handles browsing and uploads.
- Applied the eyebrow section migration to local MySQL. The full suite passed before the added regression check (45 tests), and all 10 final focused tests passed. Direct image dragging still needs a browser check.

## Previous Admin Milestones

- Fixed sidebar panel dragging by keeping pointer capture on a stationary panel, showing a drop line, and saving the new order on release. Verified drag in both directions, cancellation, and persistence with a JavaScript interaction check.

- Added Heading 1 through Heading 6 to the shared editor and preserved all six through browser-side and server-side HTML cleanup. Five focused tests passed with 61 assertions.

- Replaced the sidebar panel arrow buttons with drag-to-reorder headers. Alt+Up/Down provides a keyboard alternative, and order is retained per module in the browser.
- Added an editable Publish Date/time field, separate Update Date, and Scheduled list filters across Pages, Services, FAQs, Blog, Banners, and Testimonials. Published items with a future date are excluded from public queries until due. Removed editor return-to-list and cancel buttons.
- Applied the scheduled publication migration to local MySQL. The full suite passed on isolated SQLite with 44 tests and 351 assertions. Drag interaction still needs a browser check.

## Previous Admin Milestones

- Replaced editor formatting labels with compact SVG controls, keeping accessible names and tooltips. Blade compilation and JavaScript syntax checks passed.

- Increased the profile breadcrumb size and removed its link underline.

- Rebuilt the Sayo topbar with compact controls for refresh, CMS search (Ctrl/Cmd+K), light/dark mode, appearance, and notifications. Search returns real Pages, Services, Blog, and Media links.
- Added a themed account menu with avatar, name, email and role, plus shortcuts to General Settings, profile, security, notification preferences, and logout. Notification settings now persist per user and control the topbar lead alerts.
- Applied the notification preference migration to MySQL. Ten focused SQLite tests passed with 87 assertions. Browser layout verification remains pending.

## Previous Admin Polish

- Increased shared input and select heights in admin forms, sign-in, and the public contact form. Added a remove cross to the profile photo preview. Saving an empty avatar clears the profile assignment while preserving the library file. Six focused tests passed with 65 assertions.

- Added drag-and-drop and browse upload to the shared image picker. Uploads are saved in the Media Library and applied to the originating field. Unified profile upload with the picker and added picker support for ACF image fields and repeater images. Nine focused tests passed with 122 assertions.

- Removed resting underlines from CMS post-list titles and row actions. They appear on hover or keyboard focus.

- Enlarged post-list titles and added an editable permalink slug to Quick Edit for publicly routable posts. The homepage URL stays fixed. The previous Page and Service permalink redirects to the new one after a rename, and the original layouts are retained for renamed standard pages.
- Author continues to track the authenticated creator. Legacy records and seeded articles without a recorded creator display Not recorded. Removed FAQ category controls, the list column, and the admin category page. Existing category data is retained.
- Added the Blog module, category and tag assignment, public archive and article routes, and four seeded articles across four categories. Added desktop and mobile banner images, alternative text, caption, and a configurable secondary button.
- Replaced basic Markdown editing with a visual editor and HTML code view. Existing Markdown remains supported, and rendered HTML is sanitized. Applied the local MySQL migration and BlogSeeder. Full SQLite suite passed with 41 tests and 316 assertions. Visual browser verification remains pending.

## Previous CMS Milestone

- Added admin Banners and Testimonials. The homepage keeps its existing hero with no published banners, shows a static hero with one, and adds manual slider controls with two or more. Banner, Testimonial, and FAQ records have no public detail routes.
- Refactored Page, Service, and FAQ editors around the record title and a compact publish column. Page and Service editors open each assigned ACF group in its own tab and show ownership links for centrally managed sections. The classic-style editor uses Markdown formatting controls.
- Added General Settings tabs for FAQ, Our Process, Why Choose Us, and Call to Action. Homepage and FAQ page share the FAQ presentation settings, and individual questions remain in the FAQs module. CTA overrides apply to the six templates with that section.
- Standardized post lists with inline Edit, Quick Edit, Trash, and View where applicable. The listing includes author, date, and all assigned categories for Services and FAQs. Existing records with no stored author show Unknown.
- Added Media Library image panels to the applicable editors and reorder controls for the publishing and media panels. Panel order is saved per browser and module. Services support a featured image, banner image, and gallery. Pages and Banners have a banner image, Testimonials have a featured image, and FAQs have no media panels.
- Applied the three migrations to local MySQL. The full suite passed on isolated SQLite with the standard, ACF, and menu/media seeders (38 tests, 283 assertions). Banner controls and publishing panel movement still need a visual browser check.

## Previous Admin Milestones

- Switched standard admin links, including dashboard lead names, to the saved scheme accent and a lighter variant for dark mode.

- Rebuilt Navigation Menus as an expandable tree with drag handles, horizontal nesting, editable labels, read-only destinations, and keyboard-friendly parent and order controls.
- Menu saves validate membership and parent cycles before writing. Public header and footer navigation now render the saved hierarchy. Two focused SQLite tests passed with 29 assertions, and the JavaScript passed its syntax check. Browser drag verification remains pending.
- The local WAMP MySQL menu tables use MyISAM. A verification run exposed that transactions do not roll back these tables, so validation now precedes any writes, and the live verification fixtures were cleaned up.

## Previous Admin Work

- Improved the Documentation PRO badge contrast with dark text on a white pill for the active sidebar item. Blade templates compiled successfully.

- Made SEO sections permanently expanded, compacted preview cards, removed Bootstrap blue from the editor tabs and preview titles, and increased the Leads search control height. Three focused SQLite tests passed with 47 assertions. AI drafting is pending the OpenAI API key setup decision.

- Unified the SEO tab in page and service create/edit views with sections for focus keyphrase, search appearance, social appearance, X appearance, and canonical URL. Search and share previews update as fields change, and both share images use the existing Media Library picker.
- Existing slugs remain read-only on edit. The focus keyphrase reuses the existing metadata keyword field. Blank X overrides fall back to the general social metadata.
- Applied the X share fields migration on local MySQL and wired saved metadata to the existing public routes. Three focused MySQL tests passed with 48 assertions. Browser verification of live previews is pending.

## Previous Admin Milestones

- Added Media Library checkboxes, page-level select all, and a confirmed bulk Move to Trash action. Only selected files are soft-deleted. Four focused tests passed with 42 assertions.

- Unified the top bar, active profile tab, primary admin buttons, and default preview around the saved theme fill. The Default scheme uses the same rose-to-indigo gradient across those controls. The focused appearance tests passed (3 tests, 34 assertions).

- Reworked the Media Library into one Sayo-themed workspace with Library and Trash tabs, search, a drag-and-drop upload area, file-type filters, a compact thumbnail grid, and an attachment inspector.
- The existing delete action now moves media to Trash. Trashed files remain on disk and can be restored.
- Four focused SQLite feature tests passed with 37 assertions, including upload, Trash, and restore. Browser layout verification remains pending.

## Appearance Milestone

- Rebuilt My Profile > Appearance with 10 gradient schemes, 10 solid schemes, Sayo Logo, Default, and Custom colors. The account record now supplies the color scheme and light/dark mode on every admin page, including in a new browser.
- Kept the default rose-to-indigo fill on the topbar and active sidebar item. The dashboard welcome area, profile header, and photo fallback use neutral surfaces.
- Added direct profile photo upload into the Media Library and retained library selection. The shared image picker now has searchable thumbnail buttons, and the main Media Library uses a responsive, keyboard-accessible thumbnail grid.
- Applied migration `2026_11_24_110000_add_admin_appearance_to_users` to local MySQL. WAMP service control was unavailable, so MySQL was started directly with the existing WAMP data directory. Five focused MySQL tests passed with 35 assertions, covering account preferences, profile rendering, image upload and selection, and the Media Library. Visual browser verification remains pending.

## Previous Admin Polish

- Removed numeric badges and their count queries from the sidebar items for Media Library, Pages, ACF, and Leads.

- Enlarged the admin notification bell to 24px inside a 44px button and removed the horizontal padding that compressed the icon. The focused notification rendering test passed.

- Improved gradient header contrast and restored the visible public website shortcut in the admin sidebar.
- Shortened sidebar items to ACF and Leads, removed WordPress wording from visible admin copy, and made sidebar count pills numeric and non-wrapping.
- Reworked the dashboard Recent Leads table to fit the narrow column and link directly from each lead name. Focused admin and authentication tests passed on seeded SQLite with 11 tests and 68 assertions.

## Dashboard Theme Milestone

- Applied the rose-to-indigo default admin theme with a lavender light-mode canvas, Sayo sidebar branding, a signed-in account summary, and a responsive dashboard using real CMS metrics.
- Added an eight-week inquiry chart based on stored website submissions. Existing appearance presets can override the gradient, and the profile appearance tab can restore the default.
- Updated the shared admin layout and stylesheet, dashboard controller and Blade view, inquiry activity partial, profile appearance controls, and dashboard rendering assertions.
- Focused admin and auth tests passed on seeded SQLite (11 tests, 65 assertions). The full SQLite run had three failures involving ACF metabox content and navigation menus. The WAMP subdirectory URL returned 404, so browser layout verification and full MySQL verification remain pending.

## Previous Milestone

- Updated the admin sign-in screen with a light form panel on the left and a dark Sayo-branded welcome panel on the right. Mobile shows the sign-in form in a single column.
- Kept the existing email/password submission, password visibility toggle, remember-me option, registration link, and password recovery link. Removed inactive social sign-in buttons from the login screen.
- Updated `resources/views/auth/login.blade.php`, added `public/css/admin-login.css`, and updated the login rendering test in `tests/Feature/VuexyThemeAndAuthTest.php`.
- The focused login rendering test passed on SQLite in memory with 8 assertions. Browser and full MySQL checks are pending because the WAMP Apache and MySQL services were stopped.

## Current Checkpoint

- **Project Name**: Sayo Bright Future CMS & Admin Panel
- **Framework & Stack**: Laravel 11.57.1 (PHP 8.3), Blade Templates, Bootstrap 5, Custom CSS (Strictly No Tailwind CSS), MySQL 8/9 (`saybrightfuture`)
- **Current Phase**: Phase 1 Foundation, Phase 2 Auth & Admin Panel, Phase 3 Frontend Conversion, Phase 4 Dynamic CMS & WordPress-Style ACF + Trash System, Phase 5 Media Library, Navigation Menus, Appearance Themes, Profile Redesign, True Accordion Sibling Menus, Apex Action Buttons, Vuexy Topbar Notifications & Cover Auth Overhaul Completed
- **Current Task**: Completed Vuexy Documentation Module, Cover Auth Screens, and Topbar Notifications
- **Last Completed Tasks**:
  - **Vuexy Light Sidebar Overhaul (Image 3 Reference)**:
    - Replaced the dark background sidebar with the clean, modern **Vuexy Light Sidebar layout** matching the reference design in Image 3.
    - Switched sidebar surface to pure white (`#ffffff`) with subtle right border (`#e6e5e8`).
    - Overhauled submenus: removed the dark vertical guide line, indented items smoothly, and implemented the signature **hollow circle bullets (`â—‹`)** with 1.75px border that smoothly fill on active selection.
    - Updated active menu items to soft pill states (`#f3f2f7`), crisp dark text (`#2f2b3d`), and refined SVG stroke icons.
    - Transformed category headers into small, letter-spaced uppercase labels (`#a5a3ae`).
    - Added the sidebar header pin icon (`âŠ™`) alongside the Sayo brand mark in the top brand box.
    - Ensured full dark-mode compatibility via `[data-bs-theme="dark"]` (`#2f3349` surface with `#b6bee3` text).
  - **Overhauled Publishing Details & Professional Form UI**:
    - Transformed the right sidebar into a modern, professional **Publishing Details** widget across [pages/create.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/pages/create.blade.php), [pages/edit.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/pages/edit.blade.php), [services/create.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/services/create.blade.php), and [services/edit.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/services/edit.blade.php).
    - Changed label "Publication Status" to simply **Status** with styled badge pill indicator.
    - Moved **Page Template** selector directly into the Publishing Details sidebar widget for rapid access.
    - Added dedicated **Publish Date** (created timestamp or "Immediately upon publish") and **Update Date** (last modified timestamp with relative time) with subtle calendar and clock icons.
    - Updated primary action button to **Update Page** / **Update Service** with crisp SVG icon, secondary **Update & Return to List**, and clean cancel / trash actions.
    - Upgraded form header with segmented pill tabs with SVG icons for Page Content & ACF, SEO & Social Media, and Advanced Attributes.
  - **Cleaned Listing Pages (Removed Slug / Route Column)**:
    - Removed the redundant `SLUG / ROUTE` column from [resources/views/admin/pages/index.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/pages/index.blade.php) to create a clean, clutter-free table layout showing Page Name, Template, Status, and Actions.
    - Removed the slug code preview from [resources/views/admin/services/index.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/services/index.blade.php) listing.
  - **Vuexy-Style Split Cover Auth Suite (Attachments 8, 9, 10)**:
    - Overhauled `resources/views/auth/login.blade.php`: Left pane with 3D character (thumbs-up vector art), background glowing halo ring, floating stat cards ("Profit 624k +8.24%" with sparkline, "Order 124k +12.6%" with bar chart), Sayo brand mark, email/username input, password input with show/hide eye toggle, remember me, forgot password link, sign in button, "Create an account" link, and 4 social login buttons (Facebook, Twitter/X, GitHub, Google).
    - Created `resources/views/auth/register.blade.php`: Left pane with 3D character relaxing on modern couch with laptop, floating stat cards ("Sessions 45.1k +12.8%", "Sales 175k +16.2%"), username, email, password with eye toggle, privacy policy & terms agreement checkbox, sign up button, "Sign in instead" link, and social buttons.
    - Created `resources/views/auth/forgot-password.blade.php`: Left pane with 3D presenter character, floating settings gear and security shield icons, email input, "Send Reset Link" button, and "< Back to login" link.
    - Added registration and forgot password handlers in `AuthController.php` and registered named routes (`register`, `password.request`, `password.email`).
  - **Vuexy Floating Topbar & Interactive Notification Dropdown (Attachment 7)**:
    - Integrated a bell icon with dynamic unread badge count in `resources/views/layouts/admin.blade.php`.
    - Dropdown menu features:
      - Header with "Notification" and dynamic count pill ("X New") + mark-all-read icon.
      - Scrollable notification list showing user initials/avatar, sender name, message snippet / requested service, relative timestamp (`{{ $inq->created_at->diffForHumans(null, true) }}`), and unread blue indicator dot.
      - Footer button "View all notifications" linking to Inquiries index.
  - **Vuexy Documentation Hub & Sidebar Integration**:
    - Created `DocumentationController.php` and view `resources/views/admin/documentation/index.blade.php` replicating the Vuexy documentation screen layout.
    - Added "Documentation" link in `resources/views/layouts/admin.blade.php` sidebar under the `OVERVIEW` section.
    - Fixed Blade compilation of code snippets using escaped `@` directives (`@@if`, `@@foreach`, `@@php`, `@{{ ... }}`).
  - **Fixed HTML Ampersand Double-Escaping Bug**:
    - Resolved `&amp;` visual bug in `@section('page-title')` across `dashboard.blade.php`, `menus/index.blade.php`, `settings/index.blade.php`, `users/edit.blade.php`, `users/index.blade.php`, and `documentation/index.blade.php`.
  - **WAMP Apache Subdirectory Routing Support**:
    - Configured root redirect so both `http://localhost/sayobrightfuture-laravel` and `http://localhost/sayobrightfuture-laravel/public/admin` route cleanly without 404 errors.
  - **Full Automated Test Coverage**:
    - Created `tests/Feature/VuexyThemeAndAuthTest.php` testing documentation screen, login cover layout, registration flow, forgot password submission, and topbar notification dropdown.
    - Complete test suite passing: **28 passed, 143 assertions, 0 errors**.
  - **Media Library Direct Link & Sibling Accordion Integration**:
    - Removed submenu and dropdown chevron from Media Library; restored as a clean direct link with high-contrast count badge.
    - Integrated `data-bs-parent="#adminSidebarAccordion"` on all collapsible submenus so opening any module automatically closes sibling menus.
  - **High-Contrast Theme-Aware Sidebar Badges**:
    - Redesigned `.sidebar-pill-badge` with crystal-clear white text on frosted glass pills (`rgba(255, 255, 255, 0.15)`), eliminating invisible text contrast issues.
    - Added dedicated `.badge-new` (glowing crimson pill for new inquiries) and `.badge-success` (emerald pill for active ACF groups).
  - **Apex Shadcn Modern Action Buttons**:
    - Replaced basic boxy buttons with sleek action button pills (`.action-btn`, `.action-btn-edit`, `.action-btn-delete`, `.action-btn-view`, `.action-btn-restore`) with custom SVG icons across ACF groups, Pages, Services, FAQs, Users, Inquiries, and Navigation Menus.
    - Added smooth hover micro-interactions (elevation translateY, theme shadow highlights, dark mode compatibility).
  - **Media Library URL Generation & In-Place Alt Tag Updating**:
    - Replaced relative hardcoded paths in JS with dynamic application base URL (`mediaBaseUrl = "{{ url('admin/media') }}"`), resolving the 404 error when running in WAMP subdirectories (`http://localhost/sayobrightfuture-laravel/public/admin/media/6`).
    - Added asynchronous AJAX update support on `updateMediaForm` so Title and Alt Text update instantly in place with DOM sync and non-blocking toast notifications.
    - Updated `MediaController@update` to return JSON for AJAX and redirect with `$selectedId` for standard form submissions.
    - Added custom `#deleteMediaConfirmModal` for file deletions, replacing native browser prompts.
  - **Eliminated All Browser Native Popups (`beforeunload`, `confirm()`, `alert()`)**:
    - Removed `beforeunload` event listener completely to eliminate the native browser exit confirmation popup.
    - Built an in-page navigation guard intercepting link clicks and back button navigation with `#unsavedChangesModal` styled using appearance CSS variables (`--brand-ink`, `--brand-lime`).
    - Added global helper `window.showCustomConfirm(title, message, callback)` with custom Bootstrap confirmation modal.
    - Added global helper `window.showAdminToast(message, type)` with custom styled toast notifications.
    - Replaced 100% of native `alert()` and `confirm()` calls across all admin views.
  - **Collapsible Sidebar Accordion Navigation & Visible Submenu Chevrons**:
    - Converted all sidebar modules into expandable/collapsible accordions with clear, crisp right-hand chevron arrows (`.sidebar-chevron`) that smoothly rotate 90 degrees when opened.
    - Added dedicated submenus for each CMS module:
      - **Pages**: All Pages (`admin/pages`), Add New Page (`admin/pages/create`).
      - **Services**: All Services (`admin/services`), Add New Service (`admin/services/create`), Service Categories (`admin/services/categories`).
      - **FAQs**: All FAQs (`admin/faqs`), Add New FAQ (`admin/faqs/create`), FAQ Categories (`admin/faqs/categories`).
      - **Media Library**: All Files (`admin/media`), Images filter.
      - **Navigation Menus**: All Menus (`admin/menus`).
      - **Custom Fields (ACF)**: Field Groups (`admin/acf`), Add New Group (`admin/acf/create`).
      - **Inquiries / Leads**: All Inquiries (`admin/inquiries`), New & Unread (`admin/inquiries?status=new`).
      - **Users & Roles**: All Users (`admin/users`), Add New User (`admin/users/create`).
      - **System Settings**: General Settings (`admin/settings`), My Profile (`admin/profile`).
    - Added active route auto-expansion (`show` class) so the current section remains open with active bullet indicators.
    - Created controller actions and Blade views for `pages.create`, `services.create`, `services.categories`, `faqs.categories`, `users.create`.
    - Added "+ Add New" quick action buttons on all module index headers.
  - **Dynamic Navigation Menus**:
    - Created `menus` and `menu_items` tables with hierarchical `parent_id` support.
    - Built Admin Menu Builder ([resources/views/admin/menus/index.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/menus/index.blade.php)) with drag & drop Sortable reordering, left accordion selector (Pages, Services, Custom links) and right structure tree.
    - Added nested submenu support (dragging / indenting right creates a submenu under its parent).
    - Connected frontend header (`Main Navigation`) and footer columns (`Footer Quick Links`, `Footer Services`) dynamically via `AppServiceProvider` View Composer. Menu titles and links reflect database changes in real time.
  - **Media Library & File Manager with Auto-WebP Conversion & Cropper Studio**:
    - Uploading `.jpeg`, `.jpg`, `.png` automatically converts to `.webp` via PHP GD (`imagewebp()`).
    - Media grid with filtering (`All`, `Images`, `Video`, `Audio`, `Documents`), live search, and right-hand Attachment Details panel matching reference design.
    - Dedicated image cropping studio (`admin/media/{id}/crop` via Cropper.js) allowing crop anywhere/any position and saving cropped WebP.
    - Reusable Media Picker modal ([resources/views/admin/media/modal.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/media/modal.blade.php)) for image inputs across the CMS.
  - **User Profile & My Account Redesign**:
    - Built dedicated "My Profile" page ([resources/views/admin/profile/index.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/profile/index.blade.php)) matching reference design (Hero banner, avatar with active indicator, joined date, tabs: Account, Security/Password, Appearance, Notifications).
    - Overhauled user edit screen ([resources/views/admin/users/edit.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/users/edit.blade.php)).
  - **Theme & Appearance Engine**:
    - Integrated 2 brand logo colors (`#143e38` Pine Ink, `#dce995` Sunrise Lime) + 10 solid color presets + 10 gradient presets.
    - Interactive live swatches with persistent user theme preferences.
  - **Unsaved Changes Exit Guard & Custom Confirmation Modals**:
    - Added form dirty tracking in [resources/views/admin/partials/modals.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/admin/partials/modals.blade.php).
    - If user edits any form and tries to leave, refresh, or click back, displays custom styled Apex Shadcn modal with "Stay Here & Keep Editing", "Save as Draft & Exit", and "Discard & Exit".
    - Added custom styled Sign Out confirmation modal when clicking logout.
  - **Split-Screen Branded Auth Page**:
    - Redesigned [resources/views/auth/login.blade.php](file:///d:/wamp64/www/saybrightfuture-laravel/resources/views/auth/login.blade.php) to 50/50 split layout with left brand visual and right login form with Google & GitHub social buttons.
    - Completely removed development login shortcut buttons.
  - **Tabbed Content Architecture & Dedicated SEO Tab**:
    - Page and Service edit screens organized into tabs: Content & ACF, Dedicated SEO & Social Media (Meta Title, Description, Keywords, OG tags, Twitter card, Canonical URL, live Google SERP preview), and Advanced Settings.
  - **Save Behavior (WordPress-style Workflow)**:
    - Updated `PageController`, `ServiceController`, and `FaqController` so clicking "Save Changes" saves all page data and ACF custom fields and **stays on the edit screen** with a green success alert.
    - Added dedicated "Save & Return to List" button and clean "Cancel & Back" links.
  - **WordPress-Style Trash / Soft-Delete System**:
    - Created database migration `2026_11_23_093548_add_soft_deletes_to_cms_tables.php` adding `deleted_at` column to `pages`, `services`, `faqs`, `inquiries`, and `acf_field_groups`.
    - Added `SoftDeletes` trait to Eloquent models (`Page`, `Service`, `Faq`, `Inquiry`, `AcfFieldGroup`).
    - Added WordPress-style tab filters on listing views: **All (count)** | **Published (count)** | **Draft (count)** | **Trash (count)**.
    - Added **Restore**, **Delete Permanently** (`forceDelete`), and **Empty Trash** bulk cleanup actions.
  - **Automated Verification**:
    - Added `tests/Feature/MediaAndMenuTest.php` and `tests/Feature/TrashAndSaveTest.php`.
    - Full test suite passing: 19 tests, 98 assertions, 0 errors.

## Database Status

- **Database**: `saybrightfuture` on `127.0.0.1:3306` (MySQL)
- **Tables**: `users`, `pages`, `services`, `faqs`, `inquiries`, `settings`, `media`, `acf_field_groups`, `acf_fields`, `acf_field_values`, `cache`, `sessions`, `jobs`, `migrations`
- **Soft Deletes**: Active on `pages`, `services`, `faqs`, `inquiries`, `acf_field_groups`
- **Seeded Data**:
  - 10 users across 5 roles (superadmin, admin, editor, author, subscriber) with password `Secret123!`
  - 8 CMS pages
  - 2 core services
  - 4 FAQs
  - 11 company settings
  - 2 active ACF Field Groups (Home Hero & Repeater Highlights, About Core Values)

## Access & Credentials for Local Testing

- **Local URLs**:
  - Artisan Development Server: [http://127.0.0.1:8000](http://127.0.0.1:8000)
  - WAMP Apache Root: [http://localhost/sayobrightfuture-laravel](http://localhost/sayobrightfuture-laravel)
  - Admin Panel: [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin) or [http://localhost/sayobrightfuture-laravel/admin](http://localhost/sayobrightfuture-laravel/admin)
- **Login Credentials**:
  - Superadmin: `superadmin@saybrightfuture.test` / `Secret123!`
  - Admin: `admin@saybrightfuture.test` / `Secret123!`
  - Editor: `editor1@saybrightfuture.test` / `Secret123!`

## Commands to Resume / Test

```powershell
# Run all tests
& "D:\wamp64\bin\php\php8.3.14\php.exe" artisan test
```

## Editor and General Settings refinement — 24 November 2026

- Moved the public View action to the content card header and placed slug editing behind an inline Edit control with the route prefix fixed.
- Reordered the sidebar to place Pages, Banners, and Blog immediately after Media Library.
- Unified General Settings defaults and connected saved branding, contact, service area, and registration values to the public layout, maps, and structured data.
- Verified 9 focused feature tests with 133 assertions using an isolated SQLite database.
