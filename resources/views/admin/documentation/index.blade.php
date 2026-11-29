@extends('layouts.admin')

@section('title', 'CMS Documentation & Data Flow')
@section('page-title', 'CMS Documentation')

@push('styles')
<style>
    .doc-hero {
        background: linear-gradient(135deg, rgba(20, 62, 56, 0.06) 0%, rgba(220, 233, 149, 0.16) 100%);
        border: 1px solid rgba(20, 62, 56, 0.12);
        border-radius: 14px;
        padding: 1.25rem 1.5rem;
    }
    [data-theme="dark"] .doc-hero {
        background: linear-gradient(135deg, rgba(20, 62, 56, 0.35) 0%, rgba(15, 23, 42, 0.7) 100%);
        border-color: rgba(255, 255, 255, 0.1);
    }
    .doc-hero-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #143e38;
        color: #dce995;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        box-shadow: 0 6px 16px rgba(20, 62, 56, 0.18);
    }
    .doc-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .doc-tabs-pill {
        background: rgba(15, 23, 42, 0.05);
        padding: 4px;
        border-radius: 10px;
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
    }
    [data-theme="dark"] .doc-tabs-pill {
        background: rgba(255, 255, 255, 0.06);
    }
    .doc-tabs-pill .nav-link {
        border-radius: 8px;
        padding: 0.5rem 0.95rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: inherit;
        opacity: 0.78;
        transition: all 0.15s ease;
    }
    .doc-tabs-pill .nav-link.active {
        background: #143e38;
        color: #fff;
        opacity: 1;
        box-shadow: 0 2px 8px rgba(20, 62, 56, 0.25);
    }
    .doc-search-wrap {
        position: relative;
        min-width: 250px;
        max-width: 340px;
        flex: 1 1 250px;
    }
    .doc-search-wrap i {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.55;
        font-size: 0.82rem;
        pointer-events: none;
    }
    .doc-search-wrap input {
        padding-left: 2.2rem;
        border-radius: 9px;
        font-size: 0.85rem;
    }
    .doc-section-badge {
        width: 26px;
        height: 26px;
        border-radius: 7px;
        background: rgba(20, 62, 56, 0.1);
        color: #143e38;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    [data-theme="dark"] .doc-section-badge {
        background: rgba(220, 233, 149, 0.16);
        color: #dce995;
    }
    .doc-route-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.22rem 0.55rem;
        border-radius: 6px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        font-weight: 600;
        background: rgba(20, 62, 56, 0.08);
        color: #143e38;
        border: 1px solid rgba(20, 62, 56, 0.14);
    }
    [data-theme="dark"] .doc-route-pill {
        background: rgba(220, 233, 149, 0.12);
        color: #dce995;
        border-color: rgba(220, 233, 149, 0.22);
    }
    .doc-source-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.24rem 0.6rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        background: rgba(59, 130, 246, 0.08);
        color: #1d4ed8;
    }
    [data-theme="dark"] .doc-source-pill {
        background: rgba(96, 165, 250, 0.14);
        color: #93c5fd;
    }
    .doc-flow-arrow {
        color: #143e38;
        opacity: 0.45;
        margin: 0 0.25rem;
    }
    [data-theme="dark"] .doc-flow-arrow {
        color: #dce995;
    }
    .doc-feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.75rem;
    }
    .doc-feature-list li {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.65rem 0.8rem;
        border-radius: 9px;
        background: rgba(15, 23, 42, 0.025);
        border: 1px solid rgba(15, 23, 42, 0.06);
    }
    [data-theme="dark"] .doc-feature-list li {
        background: rgba(255, 255, 255, 0.03);
        border-color: rgba(255, 255, 255, 0.08);
    }
    .doc-feature-icon {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: rgba(20, 62, 56, 0.1);
        color: #143e38;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        flex-shrink: 0;
        margin-top: 1px;
    }
    [data-theme="dark"] .doc-feature-icon {
        background: rgba(220, 233, 149, 0.14);
        color: #dce995;
    }
    .doc-spec-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.65rem;
    }
    .doc-spec-item {
        padding: 0.65rem 0.8rem;
        border-radius: 9px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: rgba(15, 23, 42, 0.02);
    }
    [data-theme="dark"] .doc-spec-item {
        border-color: rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.03);
    }
    .doc-spec-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        opacity: 0.65;
        font-weight: 700;
        margin-bottom: 0.2rem;
    }
    .doc-spec-value {
        font-size: 0.84rem;
        font-weight: 600;
    }
    .doc-table code {
        font-size: 0.78rem;
        padding: 0.12rem 0.38rem;
        border-radius: 5px;
        background: rgba(15, 23, 42, 0.055);
    }
    [data-theme="dark"] .doc-table code {
        background: rgba(255, 255, 255, 0.09);
    }
    .doc-empty-filter {
        display: none;
        padding: 1.75rem;
        text-align: center;
    }
</style>
@endpush

@section('content')
@php
    $isSuperAdmin = auth()->user()?->isSuperAdmin() ?? false;
@endphp

<div class="doc-hero mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="doc-hero-icon" style="background: #ffffff; border: 1px solid var(--apex-border, #e2e8f0); padding: 6px;">
                <img src="{{ asset('backend/assets/images/sayo.svg') }}" alt="Sayo Bright Future" width="36" height="36" style="width: 100%; height: 100%; object-fit: contain; display: block;">
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h1 class="h5 fw-bold mb-0">CMS Documentation &amp; Data Flow</h1>
                    @if($isSuperAdmin)
                        <span class="badge bg-warning text-dark" style="font-size: 0.7rem;">Superadmin View</span>
                    @else
                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">Content Guide</span>
                    @endif
                </div>
                <p class="text-muted small mb-0">
                    Clear guide to where content is managed in the Admin Panel and how it flows to the live website.
                </p>
            </div>
        </div>
        @include('admin.partials.back-button', ['url' => route('admin.dashboard'), 'label' => 'Back to Dashboard', 'sm' => true])
    </div>
</div>

<div class="doc-toolbar">
    <ul class="nav doc-tabs-pill" id="docMainTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active d-inline-flex align-items-center gap-2"
                    id="tab-content-flow-btn"
                    data-bs-toggle="pill"
                    data-bs-target="#tab-content-flow"
                    type="button"
                    role="tab"
                    aria-controls="tab-content-flow"
                    aria-selected="true">
                <i class="fa-solid fa-diagram-project" aria-hidden="true"></i>
                <span>Page &amp; Content Flow Guide</span>
            </button>
        </li>
        @if($isSuperAdmin)
            <li class="nav-item" role="presentation">
                <button class="nav-link d-inline-flex align-items-center gap-2"
                        id="tab-dev-structure-btn"
                        data-bs-toggle="pill"
                        data-bs-target="#tab-dev-structure"
                        type="button"
                        role="tab"
                        aria-controls="tab-dev-structure"
                        aria-selected="false">
                    <i class="fa-solid fa-code" aria-hidden="true"></i>
                    <span>Development Structure &amp; Database</span>
                    <span class="badge bg-warning text-dark" style="font-size: 0.66rem;">Superadmin</span>
                </button>
            </li>
        @endif
    </ul>

    <div class="doc-search-wrap">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search"
               id="docFilterInput"
               class="form-control form-control-sm"
               placeholder="Filter routes, settings, helpers, or tables..."
               aria-label="Filter documentation">
    </div>
</div>

<div class="tab-content" id="docMainTabsContent">
    {{-- TAB 1: PAGE & CONTENT FLOW GUIDE (Visible to all admin users) --}}
    <div class="tab-pane fade show active" id="tab-content-flow" role="tabpanel" aria-labelledby="tab-content-flow-btn">
        <div class="apex-card mb-4 doc-filter-card">
            <div class="apex-card-header d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="doc-section-badge">1</span>
                    <h2 class="h6 fw-bold mb-0">Global Settings &rarr; Header, Footer &amp; Shared Sections</h2>
                </div>
                <span class="badge bg-secondary-subtle text-secondary">Site-wide</span>
            </div>
            <div class="apex-table-container">
                <table class="table apex-table doc-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 24%;">Admin Location</th>
                            <th style="width: 38%;">Fields Managed</th>
                            <th style="width: 38%;">Where It Shows on Frontend</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="doc-filter-row">
                            <td><span class="doc-source-pill"><i class="fa-solid fa-window-maximize" aria-hidden="true"></i> General Settings &rarr; Header</span></td>
                            <td class="small text-muted">Header Logo, Site Favicon, Common Banner, Header CTA Button, Announcement Bar</td>
                            <td class="small">Top announcement bar, header logo &amp; CTA button across all pages; default inner-page banner when a page has no custom banner.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-source-pill"><i class="fa-solid fa-building" aria-hidden="true"></i> General Settings &rarr; Information</span></td>
                            <td class="small text-muted">Company Name, Phone, Email, Address, Service Area, ABN, ACN, Google Map Embed, Footer Tagline &amp; Copyright</td>
                            <td class="small">Header phone link, Contact page office info &amp; map iframe, and Footer contact/copyright columns.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-source-pill"><i class="fa-solid fa-share-nodes" aria-hidden="true"></i> General Settings &rarr; Social</span></td>
                            <td class="small text-muted">Social Follow repeater (link + icon)</td>
                            <td class="small">Footer social icons and Mobile Navigation Drawer footer.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-source-pill"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> General Settings &rarr; Shared Sections</span></td>
                            <td class="small text-muted">Why Choose Us / Our Process / FAQ / CTA (Eyebrows, Titles, Highlights, Steps, Images, Buttons)</td>
                            <td class="small">Shared Homepage &amp; inner-page sections (Why Choose Us, Process Steps, FAQ intro, Bottom CTA banner).</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-source-pill"><i class="fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i> General Settings &rarr; SEO / Scripts</span></td>
                            <td class="small text-muted">Default Meta/OG/Twitter tags, Search Console, Head/Body Scripts, Custom CSS &amp; JS</td>
                            <td class="small">Rendered in <code>&lt;head&gt;</code> and before <code>&lt;/body&gt;</code> on all public pages.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="apex-card mb-4 doc-filter-card">
            <div class="apex-card-header d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="doc-section-badge">2</span>
                    <h2 class="h6 fw-bold mb-0">Pages &amp; Frontend Routes Flow</h2>
                </div>
                <span class="badge bg-secondary-subtle text-secondary">7 Public Routes</span>
            </div>
            <div class="apex-table-container">
                <table class="table apex-table doc-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 24%;">Frontend URL</th>
                            <th style="width: 28%;">Admin Source</th>
                            <th style="width: 48%;">How Data Flows to Frontend</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="doc-filter-row">
                            <td><span class="doc-route-pill">/ (Home)</span></td>
                            <td class="small fw-semibold">Pages &rarr; Home + Banners + Services + Testimonials + FAQs</td>
                            <td class="small">Banners module powers the hero slider; Pages (<code>home</code>) ACF tabs power Welcome, Services intro, Feature Banner, and Service Area; items marked <strong>Trending</strong> in Services, Testimonials, and FAQs appear on the homepage.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-route-pill">/about</span></td>
                            <td class="small fw-semibold">Pages &rarr; About Us</td>
                            <td class="small"><code>banner_image</code> sets the top banner background; ACF tabs (<em>Intro</em>, <em>Story &amp; Values</em>, <em>What We Do</em>) populate each section.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-route-pill">/our-approach</span></td>
                            <td class="small fw-semibold">Pages &rarr; Our Approach</td>
                            <td class="small"><code>banner_image</code> sets the banner; ACF tabs (<em>Intro</em>, <em>Care Details</em>, <em>Process Steps</em>) populate care pillars and numbered steps.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-route-pill">/services</span> <span class="doc-flow-arrow">&amp;</span> <span class="doc-route-pill">/services/{slug}</span></td>
                            <td class="small fw-semibold">Pages &rarr; Our Services + Services Module</td>
                            <td class="small"><code>/services</code> lists published services (9 per page with pagination). Each service detail page renders 5 sections: 1920&times;480 <code>banner_image</code>, overview + thumbnail + check-icon inclusions, 3-step process, draggable Swiper <em>Gallery</em> slider, and shared CTA.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-route-pill">/blog</span> <span class="doc-flow-arrow">&amp;</span> <span class="doc-route-pill">/blog/{category}/{slug}</span></td>
                            <td class="small fw-semibold">Blog Module + Categories/Tags</td>
                            <td class="small"><code>/blog</code> lists articles with category, tag &amp; keyword search filters (12 per page). Single articles feature a sticky 2-column layout, author/date/read-time bar, multi-image Swiper slider, Search, 5 Related Articles, Categories, and Tags.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-route-pill">/gallery</span></td>
                            <td class="small fw-semibold">Pages &rarr; Gallery (ACF Gallery)</td>
                            <td class="small">Renders images from the <em>Gallery Page Section</em> ACF gallery field with 20-item AJAX <strong>Load More</strong>, Fancybox v5 lightbox popup, and dynamic pagination canonical URLs.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-route-pill">/faqs</span></td>
                            <td class="small fw-semibold">Pages &rarr; FAQs + FAQs Module</td>
                            <td class="small">Page record controls banner/intro/sidebar CTA; FAQs module items render in a paginated card accordion (8 per page) ordered by drag-and-drop <code>sort_order</code>.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-route-pill">/contact</span> <span class="doc-flow-arrow">&amp;</span> <span class="doc-route-pill">/thank-you</span></td>
                            <td class="small fw-semibold">Pages &rarr; Contact / Thank You + Leads</td>
                            <td class="small">3 separate frontend lead forms (<strong>Contact Form</strong>, <strong>Get In Touch Form</strong>, <strong>Service Inquiry Form</strong>) with live inline validation &amp; AJAX spinner save to <strong>Leads</strong> (<code>inquiries.form_name</code>) and redirect to the ACF-powered split-card <code>/thank-you</code> page.</td>
                        </tr>
                        <tr class="doc-filter-row">
                            <td><span class="doc-route-pill">/{slug}</span> <span class="doc-flow-arrow">&amp;</span> <span class="doc-route-pill">/privacy</span></td>
                            <td class="small fw-semibold">Pages &rarr; Default / Legal Templates</td>
                            <td class="small"><code>banner_image</code> and <strong>Banner Content</strong> (<code>banner_content</code>) render inside the top hero banner; main WYSIWYG <code>content</code> renders in its own body section below the banner (with check-icon list styling for <code>ul li</code>), followed by optional Swiper gallery and shared CTA.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6 doc-filter-card">
                <div class="apex-card h-100">
                    <div class="apex-card-header d-flex align-items-center gap-2">
                        <span class="doc-section-badge">3</span>
                        <h3 class="h6 fw-bold mb-0">Navigation &amp; Menus</h3>
                    </div>
                    <div class="apex-card-body small">
                        <ul class="doc-feature-list">
                            <li class="doc-filter-row">
                                <span class="doc-feature-icon"><i class="fa-solid fa-arrows-up-down-left-right" aria-hidden="true"></i></span>
                                <div><strong>Header Menu:</strong> Drag items up/down to reorder, drag right to nest submenus, drag left to outdent. Add optional CSS classes per item.</div>
                            </li>
                            <li class="doc-filter-row">
                                <span class="doc-feature-icon"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></span>
                                <div><strong>Active States:</strong> Current page automatically receives <code>.active</code>; parent/ancestor items automatically receive <code>.parent-active</code>.</div>
                            </li>
                            <li class="doc-filter-row">
                                <span class="doc-feature-icon"><i class="fa-solid fa-columns" aria-hidden="true"></i></span>
                                <div><strong>Footer Columns &amp; Copyright:</strong> Managed via <em>Footer Column 1 (Quick Links)</em>, <em>Footer Column 2 (Services)</em>, and <em>Footer Copyright Menu</em> (<code>footer_copyright</code>).</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 doc-filter-card">
                <div class="apex-card h-100">
                    <div class="apex-card-header d-flex align-items-center gap-2">
                        <span class="doc-section-badge">4</span>
                        <h3 class="h6 fw-bold mb-0">Media Library &amp; Ordering</h3>
                    </div>
                    <div class="apex-card-body small">
                        <ul class="doc-feature-list">
                            <li class="doc-filter-row">
                                <span class="doc-feature-icon"><i class="fa-solid fa-bolt" aria-hidden="true"></i></span>
                                <div><strong>Media Uploads:</strong> Uploaded images are stored in <code>public/uploads/YYYY/MM/</code> and automatically converted to WebP for performance.</div>
                            </li>
                            <li class="doc-filter-row">
                                <span class="doc-feature-icon"><i class="fa-solid fa-images" aria-hidden="true"></i></span>
                                <div><strong>Gallery Picker:</strong> Multi-select images from the Media Library; already-added images appear blurred with an <em>Added</em> badge to prevent duplicates.</div>
                            </li>
                            <li class="doc-filter-row">
                                <span class="doc-feature-icon"><i class="fa-solid fa-grip-vertical" aria-hidden="true"></i></span>
                                <div><strong>Drag Reordering:</strong> Drag rows by the <code>⋮⋮</code> handle in Pages, Services, Banners, Testimonials, Blog, and FAQs to update display order instantly.</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 2: DEVELOPMENT STRUCTURE & DATABASE (Superadmin only) --}}
    @if($isSuperAdmin)
        <div class="tab-pane fade" id="tab-dev-structure" role="tabpanel" aria-labelledby="tab-dev-structure-btn">
            <div class="row g-3 mb-4">
                <div class="col-lg-5 doc-filter-card">
                    <div class="apex-card h-100">
                        <div class="apex-card-header d-flex align-items-center gap-2">
                            <span class="doc-section-badge"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span>
                            <h2 class="h6 fw-bold mb-0">Technology Stack</h2>
                        </div>
                        <div class="apex-card-body">
                            <div class="doc-spec-grid">
                                <div class="doc-spec-item doc-filter-row">
                                    <div class="doc-spec-label">Backend</div>
                                    <div class="doc-spec-value">Laravel 11 (PHP 8.3)</div>
                                </div>
                                <div class="doc-spec-item doc-filter-row">
                                    <div class="doc-spec-label">Templating</div>
                                    <div class="doc-spec-value">Blade (No Tailwind)</div>
                                </div>
                                <div class="doc-spec-item doc-filter-row">
                                    <div class="doc-spec-label">Admin UI</div>
                                    <div class="doc-spec-value">Bootstrap 5 + <code>admin.css</code></div>
                                </div>
                                <div class="doc-spec-item doc-filter-row">
                                    <div class="doc-spec-label">Frontend</div>
                                    <div class="doc-spec-value"><code>styles.css</code>, Swiper, JS</div>
                                </div>
                                <div class="doc-spec-item doc-filter-row">
                                    <div class="doc-spec-label">Icons</div>
                                    <div class="doc-spec-value">FontAwesome 6 Solid</div>
                                </div>
                                <div class="doc-spec-item doc-filter-row">
                                    <div class="doc-spec-label">Database</div>
                                    <div class="doc-spec-value">MySQL (<code>saybrightfuture</code>)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 doc-filter-card">
                    <div class="apex-card h-100">
                        <div class="apex-card-header d-flex align-items-center gap-2">
                            <span class="doc-section-badge"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                            <h2 class="h6 fw-bold mb-0">Middleware, RBAC &amp; Routing</h2>
                        </div>
                        <div class="apex-card-body small">
                            <ul class="doc-feature-list">
                                <li class="doc-filter-row">
                                    <span class="doc-feature-icon"><i class="fa-solid fa-user-lock" aria-hidden="true"></i></span>
                                    <div><code>EnsureAdminAccess</code> (<code>admin</code> alias): Restricts <code>/admin/*</code> to active <code>superadmin</code>, <code>admin</code>, <code>editor</code>, and <code>author</code> accounts; redirects <code>subscriber</code> to <code>/admin/login</code>.</div>
                                </li>
                                <li class="doc-filter-row">
                                    <span class="doc-feature-icon"><i class="fa-solid fa-toggle-on" aria-hidden="true"></i></span>
                                    <div><code>EnsureModuleEnabled</code> (<code>module:{key}</code> alias): Returns <code>404</code> when a module/sub-feature is globally disabled in <strong>Module Manager</strong>, and <code>403</code> when an admin user lacks per-user permission in <code>users.permissions</code>.</div>
                                </li>
                                <li class="doc-filter-row">
                                    <span class="doc-feature-icon"><i class="fa-solid fa-file-zipper" aria-hidden="true"></i></span>
                                    <div><code>CompressResponse</code>: Global Gzip compression middleware registered in <code>bootstrap/app.php</code>.</div>
                                </li>
                                <li class="doc-filter-row">
                                    <span class="doc-feature-icon"><i class="fa-solid fa-server" aria-hidden="true"></i></span>
                                    <div><strong>WAMP Root Bridge:</strong> Root <code>index.php</code> + <code>.htaccess</code> serves <code>http://localhost/saybrightfuture/</code> cleanly without exposing <code>/public/</code>.</div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="apex-card mb-4 doc-filter-card">
                <div class="apex-card-header d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="doc-section-badge"><i class="fa-solid fa-code-branch" aria-hidden="true"></i></span>
                        <h2 class="h6 fw-bold mb-0">Core Functions, Helpers &amp; Support Classes</h2>
                    </div>
                    <span class="badge bg-secondary-subtle text-secondary">6 Core Modules</span>
                </div>
                <div class="apex-table-container">
                    <table class="table apex-table doc-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 28%;">Symbol / Helper</th>
                                <th style="width: 30%;">File Location</th>
                                <th style="width: 42%;">Purpose &amp; Usage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="doc-filter-row">
                                <td><code>get_field()</code>, <code>the_field()</code>, <code>option_field()</code></td>
                                <td class="small text-muted"><code>app/helpers.php</code></td>
                                <td class="small">Reads memoized ACF field values for a Page/Service/SectionPost or global Options (<code>entity_type = 'option'</code>).</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>HasCustomFields</code> trait</td>
                                <td class="small text-muted"><code>app/Traits/HasCustomFields.php</code></td>
                                <td class="small">Provides <code>customFieldValues()</code>, <code>get_field()</code>, <code>update_field()</code>, and <code>sync_custom_fields()</code> with per-model memoization.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>ContentPermalink::url()</code>, <code>blogUrl()</code></td>
                                <td class="small text-muted"><code>app/Support/ContentPermalink.php</code></td>
                                <td class="small">Resolves canonical URLs for Pages, Services (<code>/services/{category}/{slug}</code> when categories enabled), and Blog posts (<code>/blog/{category}/{slug}</code>).</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>ModuleManager::enabled()</code>, <code>canAccess()</code></td>
                                <td class="small text-muted"><code>app/Support/ModuleManager.php</code></td>
                                <td class="small">Manages global module toggles (<code>settings.module_settings</code>) and per-user access checks combined with <code>User::canAccessModule()</code>.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>RichText::render()</code></td>
                                <td class="small text-muted"><code>app/Support/RichText.php</code></td>
                                <td class="small">Sanitizes and renders rich HTML content safely in Blade views.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>routes/web.php</code> &amp; <code>routes/admin.php</code></td>
                                <td class="small text-muted"><code>bootstrap/app.php</code></td>
                                <td class="small"><strong>Split Routing:</strong> <code>routes/web.php</code> contains public frontend routes only; <code>routes/admin.php</code> contains all auth &amp; protected <code>/admin/*</code> backend routes (registered in <code>bootstrap/app.php</code> via <code>then:</code>).</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>SmtpSetting::applyConfig()</code></td>
                                <td class="small text-muted"><code>app/Models/SmtpSetting.php</code></td>
                                <td class="small">Applies dynamic encrypted SMTP credentials from <code>smtp_settings</code> at boot and before lead notification / test emails (<code>/admin/smtp</code>).</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>ReorderController</code></td>
                                <td class="small text-muted"><code>app/Http/Controllers/Admin/ReorderController.php</code></td>
                                <td class="small">Handles drag-and-drop <code>sort_order</code> persistence via <code>POST /admin/reorder/{module}</code>.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="apex-card doc-filter-card">
                <div class="apex-card-header d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="doc-section-badge"><i class="fa-solid fa-database" aria-hidden="true"></i></span>
                        <h2 class="h6 fw-bold mb-0">MySQL Database Schema Overview (<code>saybrightfuture</code>)</h2>
                    </div>
                    <span class="badge bg-secondary-subtle text-secondary">Core Tables</span>
                </div>
                <div class="apex-table-container">
                    <table class="table apex-table doc-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 24%;">Table</th>
                                <th style="width: 28%;">Model</th>
                                <th style="width: 48%;">Key Columns &amp; Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="doc-filter-row">
                                <td><code>users</code></td>
                                <td class="small"><code>App\Models\User</code></td>
                                <td class="small"><code>role</code>, <code>permissions</code> (JSON module map), <code>status</code>, theme preferences, <code>last_login_at</code>.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>pages</code></td>
                                <td class="small"><code>App\Models\Page</code></td>
                                <td class="small"><code>title</code>, <code>slug</code>, <code>original_slug</code>, <code>subtitle</code>, <code>template</code>, <code>banner_image</code>, <code>banner_content</code>, <code>content</code>, SEO/OG/Twitter fields, <code>sort_order</code>, soft deletes.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>services</code></td>
                                <td class="small"><code>App\Models\Service</code></td>
                                <td class="small"><code>title</code>, <code>slug</code>, <code>category</code>, <code>categories</code> (JSON), <code>image</code>, <code>banner_image</code>, <code>features</code>, <code>is_trending</code>, <code>sort_order</code>.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>section_posts</code></td>
                                <td class="small"><code>App\Models\SectionPost</code></td>
                                <td class="small">Unified table for <code>kind</code> = <code>banners</code>, <code>testimonials</code>, <code>blog</code>; stores <code>image</code>, <code>mobile_image</code>, <code>banner_image</code>, <code>categories</code>, <code>tags</code>, <code>sort_order</code>.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>faqs</code></td>
                                <td class="small"><code>App\Models\Faq</code></td>
                                <td class="small"><code>question</code>, <code>answer</code>, <code>category</code>, <code>is_trending</code>, <code>sort_order</code>, <code>status</code>.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>menus</code> &amp; <code>menu_items</code></td>
                                <td class="small"><code>Menu</code> / <code>MenuItem</code></td>
                                <td class="small"><code>location</code> (<code>header</code>, <code>footer_quick</code>, <code>footer_services</code>, <code>footer_copyright</code>), nested <code>parent_id</code>, <code>css_class</code>, polymorphic <code>model_id</code>.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>acf_field_groups</code>, <code>acf_fields</code>, <code>acf_field_values</code>, <code>acf_options_pages</code></td>
                                <td class="small"><code>AcfFieldGroup</code>, <code>AcfField</code>, <code>AcfFieldValue</code>, <code>AcfOptionsPage</code></td>
                                <td class="small">Dynamic custom field definitions, location rules, repeater/gallery/tab structures, and polymorphic entity values.</td>
                            </tr>
                            <tr class="doc-filter-row">
                                <td><code>terms</code>, <code>media</code>, <code>settings</code>, <code>smtp_settings</code>, <code>inquiries</code></td>
                                <td class="small"><code>Term</code>, <code>Media</code>, <code>Setting</code>, <code>SmtpSetting</code>, <code>Inquiry</code></td>
                                <td class="small">Taxonomies, Media Library metadata, system/module JSON settings, encrypted dynamic SMTP config, and leads separated by <code>form_name</code>.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="apex-card doc-empty-filter mt-3" id="docEmptyFilter">
    <i class="fa-solid fa-filter-circle-xmark fa-lg text-muted mb-2" aria-hidden="true"></i>
    <p class="small text-muted mb-0">No documentation entries match your filter. Try a different keyword.</p>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('docFilterInput');
    const emptyNotice = document.getElementById('docEmptyFilter');
    const tabs = document.querySelectorAll('#docMainTabs [data-bs-toggle="pill"]');

    function applyFilter() {
        const query = (input?.value || '').trim().toLowerCase();
        const activePane = document.querySelector('#docMainTabsContent .tab-pane.active');
        if (!activePane) return;

        let visibleTotal = 0;
        activePane.querySelectorAll('.doc-filter-card').forEach(card => {
            const rows = card.querySelectorAll('.doc-filter-row');
            let cardVisible = 0;
            rows.forEach(row => {
                const match = !query || row.textContent.toLowerCase().includes(query);
                row.style.display = match ? '' : 'none';
                if (match) cardVisible++;
            });
            card.style.display = cardVisible > 0 ? '' : 'none';
            visibleTotal += cardVisible;
        });

        if (emptyNotice) {
            emptyNotice.style.display = (query && visibleTotal === 0) ? 'block' : 'none';
        }
    }

    input?.addEventListener('input', applyFilter);
    tabs.forEach(tab => tab.addEventListener('shown.bs.tab', applyFilter));
});
</script>
@endpush
