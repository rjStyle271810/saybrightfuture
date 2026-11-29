@extends('layouts.admin')

@section('title', 'Documentation & Developer Guide')
@section('page-title', 'CMS Documentation')

@section('content')
<div class="vuexy-docs-container">
    <!-- Vuexy Documentation Hero Header (Matching Image 5) -->
    <div class="vuexy-docs-hero mb-4 p-4 p-md-5 rounded-4 position-relative overflow-hidden text-start" 
         style="background: linear-gradient(135deg, rgba(20, 62, 56, 0.08) 0%, rgba(220, 233, 149, 0.15) 100%); border: 1px solid rgba(20, 62, 56, 0.12);">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-brand-subtle text-brand fw-bold px-3 py-1 mb-3 rounded-pill text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                    Enterprise CMS v2.0 &bull; Developer Documentation
                </span>
                <h1 class="display-6 fw-bold text-dark mb-2" style="letter-spacing: -0.02em;">
                    Rapidly build stunning Web Apps with Sayo Bright Future <span style="font-size: 1.8rem;">🚀</span>
                </h1>
                <p class="fs-6 text-muted mb-4" style="max-width: 620px; line-height: 1.6;">
                    Developer friendly, highly customizable &amp; carefully crafted dynamic CMS architecture on Laravel 11, Blade, Bootstrap 5, and MySQL.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#quick-start" class="btn btn-brand px-4 py-2 fw-semibold">
                        ⚡ Quick Start Guide
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary px-4 py-2">
                        ← Back to Dashboard
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-end">
                <div class="brand-mark mx-auto shadow" style="width: 100px; height: 100px; border-radius: 20px;">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="width: 56px; height: 56px;">
                        <path d="M4 13h16M7 13a5 5 0 0 1 10 0M12 3v3m-7.1-.1L7 8m12.1-2.1L17 8M6 17h12m-9 4h6" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Documentation Quick Search -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h5 class="fw-bold m-0 text-dark">Architecture &amp; Feature Modules</h5>
            <small class="text-muted">Select any card below to view detailed code references, APIs, and workflows</small>
        </div>
        <div class="search-input-group" style="width: 280px;">
            <svg class="search-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" id="docSearchInput" class="w-100" placeholder="Filter documentation topics..." oninput="filterDocCards(this.value)">
        </div>
    </div>

    <!-- Vuexy Grid of Feature Cards (Matching Image 5) -->
    <div class="row g-4" id="docCardsContainer">
        <!-- Card 1: Quick Start -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(239, 68, 68, 0.1); color: #ef4444; font-size: 1.3rem;">
                            🚀
                        </div>
                        <span class="badge bg-light text-muted border">Foundation</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Quick Start</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        Jump-start local development using Artisan CLI, MySQL <code>saybrightfuture</code>, and preconfigured environment variables without touching config files.
                    </p>
                </div>
                <a href="#quick-start-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalQuickStart">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>

        <!-- Card 2: Customize Easily -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(245, 158, 11, 0.1); color: #f59e0b; font-size: 1.3rem;">
                            🎨
                        </div>
                        <span class="badge bg-light text-muted border">Appearance</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Customize Easily</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        Customize the look super easily: 2 logo brand colors (Pine Ink <code>#143e38</code> &amp; Sunrise Lime <code>#dce995</code>), 10 solid colors, 10 gradients, and light/dark modes.
                    </p>
                </div>
                <a href="#appearance-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalAppearance">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>

        <!-- Card 3: Template & Blade Architecture -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(16, 185, 129, 0.1); color: #10b981; font-size: 1.3rem;">
                            📄
                        </div>
                        <span class="badge bg-light text-muted border">Frontend</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Website Pages &amp; Blades</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        Full conversion of 8 static HTML pages into dynamic Laravel Blade views preserving typography, colors, mobile navigation drawer, and design fidelity.
                    </p>
                </div>
                <a href="#blades-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalBlades">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>

        <!-- Card 4: ACF -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(99, 102, 241, 0.1); color: #6366f1; font-size: 1.3rem;">
                            🗂️
                        </div>
                        <span class="badge bg-light text-muted border">ACF Pro</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">ACF</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        Custom field groups, text, image, select, and repeater arrays. Includes intelligent location rules matching pages, templates, or services automatically.
                    </p>
                </div>
                <a href="#acf-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalAcf">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>

        <!-- Card 5: Useful Helper Methods -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(14, 165, 233, 0.1); color: #0ea5e9; font-size: 1.3rem;">
                            ⚡
                        </div>
                        <span class="badge bg-light text-muted border">Helpers</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Useful Helper Methods</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        Global <code>get_field($name, $entity)</code>, option fallback <code>get_field($name, 'option')</code>, <code>have_rows()</code>, and <code>get_sub_field()</code> for clean templates.
                    </p>
                </div>
                <a href="#helpers-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalHelpers">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>

        <!-- Card 6: Dynamic Navigation Menus -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(236, 72, 153, 0.1); color: #ec4899; font-size: 1.3rem;">
                            🧭
                        </div>
                        <span class="badge bg-light text-muted border">Menus</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Dynamic Navigation Menus</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        Visual menu builder supporting drag &amp; drop ordering, submenus, theme locations (header, footer columns), and dynamic column titles across all views.
                    </p>
                </div>
                <a href="#menus-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalMenus">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>

        <!-- Card 7: Media Library & WebP Cropper -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(168, 85, 247, 0.1); color: #a855f7; font-size: 1.3rem;">
                            🖼️
                        </div>
                        <span class="badge bg-light text-muted border">Storage</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Media Library &amp; WebP Studio</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        Automatic conversion of JPG/PNG to WebP, freeform Cropper.js studio, Attachment Details panel with live AJAX Alt Tag and Title updates.
                    </p>
                </div>
                <a href="#media-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalMedia">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>

        <!-- Card 8: SEO & OpenGraph Engine -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(20, 184, 166, 0.1); color: #14b8a6; font-size: 1.3rem;">
                            🔍
                        </div>
                        <span class="badge bg-light text-muted border">SEO</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">SEO &amp; OpenGraph Engine</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        Live Google SERP preview, meta tags, OpenGraph Facebook / LinkedIn tags, Twitter card configuration, canonical URL resolver, and JSON-LD schema.
                    </p>
                </div>
                <a href="#seo-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalSeo">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>

        <!-- Card 9: RBAC, Soft Deletes & Dialogs -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(234, 88, 12, 0.1); color: #ea580c; font-size: 1.3rem;">
                            🛡️
                        </div>
                        <span class="badge bg-light text-muted border">Security</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">RBAC, Trash &amp; Custom Dialogs</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        5 user roles (Superadmin, Admin, Editor, Author, Subscriber), soft-deletes with Trash &amp; Restore, and zero native browser popups with custom modals.
                    </p>
                </div>
                <a href="#security-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalSecurity">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>

        <!-- Card 10: FAQs, Categories & Global Options -->
        <div class="col-md-6 col-xl-4 doc-card-item">
            <div class="vuexy-doc-card h-100 p-4 rounded-3 border bg-white shadow-sm d-flex flex-column justify-content-between transition-all" style="border-radius: 12px;">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="doc-icon-box rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(59, 130, 246, 0.1); color: #3b82f6; font-size: 1.3rem;">
                            ⚙️
                        </div>
                        <span class="badge bg-light text-muted border">ACF Plus</span>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">FAQs, Categories &amp; Global Options</h5>
                    <p class="text-muted small mb-3" style="line-height: 1.55;">
                        Attach custom fields to FAQs and Categories/Tags. Create site-wide theme options on the Global Options Page accessible anywhere via <code>option_field()</code>.
                    </p>
                </div>
                <a href="#options-detail" class="text-brand fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalOptions">
                    <span>Read Guide</span>
                    <span>&rsaquo;</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================================
     DETAILED DOCUMENTATION MODALS (Interactive Walkthroughs)
     ========================================================================= -->

<!-- Modal 1: Quick Start -->
<div class="modal fade" id="modalQuickStart" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 p-2 bg-danger-subtle text-danger fs-4">🚀</span>
                    <div>
                        <h5 class="modal-title fw-bold m-0 text-dark">Quick Start &amp; Architecture</h5>
                        <small class="text-muted">Local environment setup and application structure</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-bold text-dark mb-2">Technology Stack</h6>
                <ul class="small text-secondary mb-3">
                    <li><strong>Framework:</strong> Laravel 11.57.1 (PHP 8.3)</li>
                    <li><strong>Database:</strong> MySQL 8/9 (<code>saybrightfuture</code>)</li>
                    <li><strong>UI Layer:</strong> Blade templates + Bootstrap 5 + Custom CSS (Strictly NO Tailwind CSS)</li>
                    <li><strong>Local Environment:</strong> WAMP Apache (Port 80) / PHP Artisan Serve (Port 8000)</li>
                </ul>

                <h6 class="fw-bold text-dark mb-2">Essential CLI Commands</h6>
                <pre class="bg-dark text-light p-3 rounded-3 small"><code># Run Automated Test Suite (23 Feature & Unit Tests)
&amp; "D:\wamp64\bin\php\php8.3.14\php.exe" artisan test

# Run Migrations &amp; Seeders
&amp; "D:\wamp64\bin\php\php8.3.14\php.exe" artisan migrate --seed

# Start Artisan Development Server
&amp; "D:\wamp64\bin\php\php8.3.14\php.exe" artisan serve --host=127.0.0.1 --port=8000</code></pre>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2: Appearance & Theme Engine -->
<div class="modal fade" id="modalAppearance" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 p-2 bg-warning-subtle text-warning fs-4">🎨</span>
                    <div>
                        <h5 class="modal-title fw-bold m-0 text-dark">Theme Customizer &amp; Appearance</h5>
                        <small class="text-muted">Color engine, gradients, and theme persistence</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-bold text-dark mb-2">Official Sayo Brand Colors</h6>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded border d-flex align-items-center gap-2">
                            <span class="rounded-circle shadow-sm" style="width: 28px; height: 28px; background: #143e38;"></span>
                            <div>
                                <strong class="small d-block">Brand Pine Ink</strong>
                                <code>#143e38</code>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded border d-flex align-items-center gap-2">
                            <span class="rounded-circle shadow-sm" style="width: 28px; height: 28px; background: #dce995;"></span>
                            <div>
                                <strong class="small d-block">Brand Sunrise Lime</strong>
                                <code>#dce995</code>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-2">Presets Available in My Profile:</h6>
                <ul class="small text-secondary mb-3">
                    <li><strong>10 Solid Palettes:</strong> Emerald Green, Ocean Blue, Royal Indigo, Amethyst Violet, Crimson Rose, Amber Sun, Dark Slate, Teal Cyan, Forest Pine, Warm Coral.</li>
                    <li><strong>10 Gradients:</strong> Midnight Forest, Electric Aurora, Deep Ocean, Purple Haze, Sunset Flame, Cosmic Violet, Emerald Dusk, Neon Cyber, Rose Glow, Warm Amber.</li>
                    <li><strong>Theme Switcher:</strong> Light / Dark mode toggle in topbar with local storage persistence.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Modal 4: ACF Engine -->
<div class="modal fade" id="modalAcf" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 p-2 bg-indigo-subtle text-primary fs-4">🗂️</span>
                    <div>
                        <h5 class="modal-title fw-bold m-0 text-dark">WordPress ACF Pro Engine (All 25 Field Types)</h5>
                        <small class="text-muted">Field groups, repeaters, flexible content, oEmbed, gallery, and Blade rendering</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <h6 class="fw-bold text-dark mb-2">Supported Field Types (7 Semantic Categories):</h6>
                        <ul class="list-unstyled small mb-3">
                            <li class="mb-1"><strong>• Basic:</strong> <code>text</code>, <code>textarea</code>, <code>number</code>, <code>range</code>, <code>email</code>, <code>url</code>, <code>password</code></li>
                            <li class="mb-1"><strong>• Choice:</strong> <code>select</code> (single/multiple), <code>checkbox</code>, <code>radio</code>, <code>button_group</code>, <code>boolean</code> (switch)</li>
                            <li class="mb-1"><strong>• Content &amp; Media:</strong> <code>image</code>, <code>file</code>, <code>gallery</code>, <code>wysiwyg</code>, <code>oembed</code></li>
                            <li class="mb-1"><strong>• Relational:</strong> <code>link</code> (title, url, target), <code>page_link</code> (CMS pages &amp; services)</li>
                            <li class="mb-1"><strong>• Advanced &amp; Pickers:</strong> <code>google_map</code>, <code>date_picker</code>, <code>time_picker</code>, <code>date_time_picker</code>, <code>color_picker</code></li>
                            <li class="mb-1"><strong>• Layout:</strong> <code>group</code>, <code>accordion</code>, <code>tab</code>, <code>message</code></li>
                            <li class="mb-1"><strong>• Modular:</strong> <code>repeater</code>, <code>flexible_content</code></li>
                        </ul>

                        <h6 class="fw-bold text-dark mb-2">Blade Helpers &amp; Syntax:</h6>
                        <pre class="bg-dark text-light p-3 rounded-3 small"><code>&lt;!-- Basic scalar / text --&gt;
&lt;h1&gt;@@php echo get_field('hero_eyebrow', $page); @@endphp&lt;/h1&gt;

&lt;!-- Responsive oEmbed (YouTube / Vimeo) --&gt;
@@php echo get_oembed('video_tour', $page); @@endphp

&lt;!-- Gallery Array of Images --&gt;
@@foreach(get_gallery('project_photos', $page) as $photoUrl)
    &lt;img src="@{{ $photoUrl }}" alt="Photo" class="rounded"&gt;
@@endforeach

&lt;!-- Compound Button Link with Target --&gt;
@@php $btn = get_field('cta_button', $page); @@endphp
@@if($btn)
    &lt;a href="@{{ $btn['url'] }}" target="@{{ $btn['target'] ?? '_self' }}" class="btn btn-brand"&gt;
        @{{ $btn['title'] }}
    &lt;/a&gt;
@@endif</code></pre>
                    </div>

                    <div class="col-lg-6">
                        <h6 class="fw-bold text-dark mb-2">Repeaters &amp; Flexible Modular Layouts:</h6>
                        <pre class="bg-dark text-light p-3 rounded-3 small"><code>&lt;!-- Repeater Rows --&gt;
@@if(have_rows('feature_items', $page))
    @@foreach(get_field('feature_items', $page) as $row)
        &lt;div class="col-md-4"&gt;
            &lt;h4&gt;@{{ get_sub_field($row, 'title') }}&lt;/h4&gt;
            &lt;p&gt;@{{ get_sub_field($row, 'description') }}&lt;/p&gt;
        &lt;/div&gt;
    @@endforeach
@@endif

&lt;!-- Flexible Content Blocks --&gt;
@@foreach(get_flexible_content('page_sections', $page) as $block)
    @@if($block['acf_fc_layout'] === 'hero_banner')
        &lt;section class="hero-block"&gt;
            &lt;h2&gt;@{{ $block['heading'] }}&lt;/h2&gt;
        &lt;/section&gt;
    @@elseif($block['acf_fc_layout'] === 'features_grid')
        &lt;section class="features-block"&gt;...&lt;/section&gt;
    @@endif
@@endforeach

&lt;!-- Options Fallback (Global Site Settings) --&gt;
&lt;span&gt;@{{ get_field('contact_phone', 'option') }}&lt;/span&gt;</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 5: Helpers -->
<div class="modal fade" id="modalHelpers" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 p-2 bg-info-subtle text-info fs-4">⚡</span>
                    <div>
                        <h5 class="modal-title fw-bold m-0 text-dark">Global Helper Methods (app/helpers.php)</h5>
                        <small class="text-muted">WordPress ACF and CMS convenience functions</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="bg-light">
                        <tr>
                            <th>Function</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>get_field($name, $entity, $default)</code></td>
                            <td>Fetches an ACF field from a Page/Service model or global option fallback.</td>
                        </tr>
                        <tr>
                            <td><code>get_oembed($name, $entity, $args)</code></td>
                            <td>Renders responsive 16:9 iframe video embeds for YouTube / Vimeo URLs.</td>
                        </tr>
                        <tr>
                            <td><code>get_gallery($name, $entity)</code></td>
                            <td>Returns normalized array of image URLs from a gallery field.</td>
                        </tr>
                        <tr>
                            <td><code>get_flexible_content($name, $entity)</code></td>
                            <td>Returns array of modular layout block dictionaries with <code>acf_fc_layout</code>.</td>
                        </tr>
                        <tr>
                            <td><code>have_rows($name, $entity)</code></td>
                            <td>Returns true if a repeater or flexible content field exists and contains rows.</td>
                        </tr>
                        <tr>
                            <td><code>get_sub_field($row, $subFieldName)</code></td>
                            <td>Safely extracts a sub-field value from a repeater or layout row.</td>
                        </tr>
                        <tr>
                            <td><code>setting($key, $default)</code></td>
                            <td>Fetches a setting value directly from the <code>settings</code> database table.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal 6: Navigation Menus -->
<div class="modal fade" id="modalMenus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 p-2 bg-pink-subtle text-danger fs-4">🧭</span>
                    <div>
                        <h5 class="modal-title fw-bold m-0 text-dark">Dynamic Navigation Menus</h5>
                        <small class="text-muted">Database hierarchy and theme locations</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-bold text-dark mb-2">Theme Locations &amp; Auto View Composer</h6>
                <p class="small text-secondary mb-3">
                    Menus are linked to theme locations: <code>header</code> (Main Navigation), <code>footer_quick</code> (Quick Links), and <code>footer_services</code> (Our Services).
                    The <code>AppServiceProvider</code> automatically provides these menus to all frontend templates via a View Composer.
                </p>
                <pre class="bg-dark text-light p-3 rounded-3 small"><code>// Frontend Blade rendering with submenus
@@if(isset($headerMenu) &amp;&amp; $headerMenu-&gt;rootItems-&gt;count() &gt; 0)
    @@foreach($headerMenu-&gt;rootItems as $item)
        @@if($item-&gt;children-&gt;count() &gt; 0)
            &lt;details&gt;
                &lt;summary&gt;@{{ $item-&gt;title }}&lt;/summary&gt;
                &lt;div class="dropdown"&gt;
                    @@foreach($item-&gt;children as $child)
                        &lt;a href="@{{ $child-&gt;resolved_url }}"&gt;@{{ $child-&gt;title }}&lt;/a&gt;
                    @@endforeach
                &lt;/div&gt;
            &lt;/details&gt;
        @@else
            &lt;a href="@{{ $item-&gt;resolved_url }}"&gt;@{{ $item-&gt;title }}&lt;/a&gt;
        @@endif
    @@endforeach
@@endif</code></pre>
            </div>
        </div>
    </div>
</div>

<!-- Modal 7: Media & WebP -->
<div class="modal fade" id="modalMedia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 p-2 bg-purple-subtle text-primary fs-4">🖼️</span>
                    <div>
                        <h5 class="modal-title fw-bold m-0 text-dark">Media Library &amp; WebP Cropper</h5>
                        <small class="text-muted">Storage pipeline, Cropper.js studio, and WebP generation</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-bold text-dark mb-2">Automatic WebP Pipeline</h6>
                <p class="small text-secondary mb-3">
                    When uploading <code>.jpg</code>, <code>.jpeg</code>, or <code>.png</code> files via drag &amp; drop or file browser, the backend automatically converts them into modern compressed <strong>WebP</strong> using PHP GD (<code>imagewebp()</code>), reducing payload size by up to 80% without loss of quality.
                </p>
                <h6 class="fw-bold text-dark mb-2">Freeform Cropper Studio</h6>
                <p class="small text-secondary mb-0">
                    The Cropper studio at <code>admin/media/{id}/crop</code> allows freeform cropping at any aspect ratio or coordinates. Saving produces a cropped WebP object stored on disk and linked in the media library.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Modal 8: SEO -->
<div class="modal fade" id="modalSeo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 p-2 bg-teal-subtle text-success fs-4">🔍</span>
                    <div>
                        <h5 class="modal-title fw-bold m-0 text-dark">SEO &amp; OpenGraph Social Engine</h5>
                        <small class="text-muted">SERP snippet preview and social sharing metadata</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-bold text-dark mb-2">Live Google SERP Snippet Preview</h6>
                <p class="small text-secondary mb-3">
                    Page and Service edit screens feature a real-time Google SERP simulation showing how Meta Title and Meta Description will appear in search results as you type.
                </p>
                <h6 class="fw-bold text-dark mb-2">OpenGraph &amp; Twitter Cards</h6>
                <p class="small text-secondary mb-0">
                    Supports <code>og:title</code>, <code>og:description</code>, <code>og:image</code>, <code>twitter:card</code> (summary or summary_large_image), and canonical URL tags to maximize engagement on Facebook, LinkedIn, X, and search engine crawlers.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Modal 9: Security & RBAC -->
<div class="modal fade" id="modalSecurity" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 p-2 bg-orange-subtle text-danger fs-4">🛡️</span>
                    <div>
                        <h5 class="modal-title fw-bold m-0 text-dark">Security, RBAC &amp; Trash System</h5>
                        <small class="text-muted">Role authorization, soft delete architecture, and custom modals</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-bold text-dark mb-2">5-Tier RBAC Hierarchy</h6>
                <ul class="small text-secondary mb-3">
                    <li><strong>Superadmin:</strong> Unrestricted access to settings, users, ACF, and system configs.</li>
                    <li><strong>Admin:</strong> Manages website pages, services, media, and leads.</li>
                    <li><strong>Editor:</strong> Content authoring, page editing, and FAQ updates.</li>
                    <li><strong>Author:</strong> Draft creation.</li>
                    <li><strong>Subscriber:</strong> Front-end client read-only account.</li>
                </ul>

                <h6 class="fw-bold text-dark mb-2">Trash System</h6>
                <p class="small text-secondary mb-0">
                    Pages, Services, FAQs, Inquiries, and ACF groups implement Laravel <code>SoftDeletes</code>. Deleted items move into the <strong>Trash</strong> tab where they can be <strong>Restored</strong> or <strong>Permanently Removed</strong> from the database.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Modal 10: FAQs, Categories/Tags & Global Options Page -->
<div class="modal fade" id="modalOptions" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-3 p-2 bg-primary-subtle text-primary fs-4">⚙️</span>
                    <div>
                        <h5 class="modal-title fw-bold m-0 text-dark">ACF on FAQs, Categories &amp; Global Options</h5>
                        <small class="text-muted">First-class post types, taxonomy custom fields, and global theme options</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-bold text-dark mb-2">1. FAQs as a Post Type in ACF</h6>
                <p class="small text-secondary mb-3">
                    When creating an ACF Field Group, choose <strong>Location Rules: Post Type is equal to FAQs</strong>. Any custom fields (text, wysiwyg, image, repeater, etc.) will render on FAQ create/edit screens and save automatically into <code>acf_field_values</code>. Access them in Blade using <code>$faq->get_field('field_name')</code> or <code>get_field('field_name', $faq)</code>.
                </p>

                <h6 class="fw-bold text-dark mb-2">2. Custom Fields on Categories &amp; Tags</h6>
                <p class="small text-secondary mb-3">
                    To attach custom fields to categories or tags (such as category banner images, icon badges, or custom colors), set <strong>Location Rules: Taxonomy is equal to All Categories &amp; Tags</strong> (or specific taxonomies like Blog Categories or Service Categories). Navigate to <strong>Categories &amp; Tags</strong> in the admin menu to manage terms, and custom fields will appear on their edit screens. Access them via <code>$term->get_field('field_name')</code> or <code>get_taxonomy_field('category-slug', 'field_name')</code>.
                </p>

                <h6 class="fw-bold text-dark mb-2">3. Global Options Page</h6>
                <p class="small text-secondary mb-3">
                    Create an ACF Field Group with <strong>Location Rules: Options Page is equal to Global Options</strong>. Visit <strong>Custom Fields &gt; Options Page</strong> in the admin sidebar to manage these values in one central place.
                </p>

                <h6 class="fw-bold text-dark mb-2">4. Accessing Options Data Globally</h6>
                <div class="bg-light p-3 rounded-2 border">
                    <ul class="small text-secondary mb-0 font-monospace">
                        <li><code>option_field('header_announcement_bar')</code> - returns formatted value</li>
                        <li><code>the_option_field('primary_phone_number')</code> - directly echoes value</li>
                        <li><code>get_field('footer_copyright_notice', 'option')</code> - WordPress ACF syntax</li>
                        <li><code>@{{ $site_options['primary_support_email'] ?? '' }}</code> - global Blade variable</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function filterDocCards(query) {
        const q = query.toLowerCase().trim();
        const cards = document.querySelectorAll('.doc-card-item');
        cards.forEach(card => {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(q) ? 'block' : 'none';
        });
    }
</script>

<style>
    .vuexy-doc-card {
        transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s ease;
    }
    .vuexy-doc-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04) !important;
        border-color: rgba(20, 62, 56, 0.3) !important;
    }
</style>
@endsection
