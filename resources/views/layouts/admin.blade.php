<!doctype html>
@php
    $account = auth()->user();
    $themeKey = $account->adminTheme();
    $displayMode = $account->display_mode === 'dark' ? 'dark' : 'light';
    $themePresets = array_merge(...array_values(config('admin-themes')));
    $palette = $themePresets[$themeKey] ?? [];
    $custom = $themeKey === 'custom' ? $account->custom_admin_colors : [];
    $accent = $custom['button'] ?? ($palette[1] ?? '#143e38');
    $channels = array_map(fn ($channel) => hexdec($channel) / 255, str_split(substr($accent, 1), 2));
    $linear = array_map(fn ($channel) => $channel <= .04045 ? $channel / 12.92 : (($channel + .055) / 1.055) ** 2.4, $channels);
    $accentLuminance = .2126 * $linear[0] + .7152 * $linear[1] + .0722 * $linear[2];
    $accentText = $custom && $accentLuminance > .179 ? '#000000' : '#ffffff';
    $headerFill = isset($palette[2]) ? 'linear-gradient(105deg, '.$accent.', '.$palette[2].')' : $accent;
@endphp
<html lang="en" data-bs-theme="{{ $displayMode }}" data-admin-theme="{{ $themeKey }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CMS &amp; Administration') | Sayo Bright Future Support</title>
    <link rel="icon" href="{{ asset('backend/assets/images/sayo.svg') }}" type="image/svg+xml">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="{{ asset('vendor/fontawesome/css/fontawesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/fontawesome/css/solid.min.css') }}" rel="stylesheet">
    <!-- Apex Shadcn + ACF Admin CSS -->
    <link href="{{ asset('backend/assets/css/admin.css') }}?v={{ filemtime(public_path('backend/assets/css/admin.css')) }}" rel="stylesheet">
    @if ($themeKey !== 'default')
        <style>
            :root {
                --admin-header-fill: {{ $headerFill }};
                --brand-ink: {{ $accent }};
                --admin-header-foreground: {{ $accentText }};
                --brand-ink-hover: color-mix(in srgb, {{ $accent }}, black 16%);
                --brand-ink-subtle: color-mix(in srgb, {{ $accent }} 12%, transparent);
            }
            :root[data-bs-theme="light"] {
                --apex-bg: {{ $custom['body'] ?? "color-mix(in srgb, $accent 8%, #f8fafc)" }};
                --apex-card-bg: {{ $custom['surface'] ?? '#ffffff' }};
                --apex-text-main: {{ $custom['text'] ?? '#0f172a' }};
                --bs-body-color: var(--apex-text-main);
                --bs-body-bg: var(--apex-card-bg);
            }
        </style>
    @endif
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar Backdrop for Mobile -->
        <div class="sidebar-backdrop d-none" id="sidebarBackdrop"></div>

        <!-- Sidebar: Vuexy Style Vertical Sidebar (Image 3) -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand-box">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none gap-2">
                    <img class="admin-brand-logo brand-mark" src="{{ asset('backend/assets/images/sayo.svg') }}" alt="">
                    <span class="brand-name">
                        Sayo Bright Future
                    </span>
                </a>
                <span class="sidebar-collapse-pin d-none d-lg-flex" title="Sidebar Pin">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="8"/>
                        <circle cx="12" cy="12" r="3" fill="currentColor"/>
                    </svg>
                </span>
            </div>

            @php
                $accountLabel = auth()->user()->display_name ?: auth()->user()->name;
            @endphp
            <div class="sidebar-account">
                <a href="{{ route('admin.profile.show') }}" class="sidebar-account-avatar" aria-label="My profile">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar_url }}" alt="">
                    @else
                        <span aria-hidden="true">{{ Str::upper(Str::substr($accountLabel, 0, 1)) }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.profile.show') }}" class="sidebar-account-name">{{ $accountLabel }}</a>
            </div>

            <div class="sidebar-scrollable" id="adminSidebarAccordion">
                <div class="sidebar-category">Overview</div>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Dashboard</span>
                </a>
                @if(\App\Support\ModuleManager::canAccess('documentation'))
                <a href="{{ route('admin.documentation') }}" class="sidebar-item {{ request()->routeIs('admin.documentation') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span>Documentation</span>
                    <span class="badge sidebar-pro-badge ms-auto">PRO</span>
                </a>
                @endif
                @if(\App\Support\ModuleManager::canAccess('options'))
                @php
                    $optionsActive = request()->routeIs('admin.options.*');
                    $sidebarOptionsPages = \Illuminate\Support\Facades\Schema::hasTable('acf_options_pages')
                        ? \App\Models\AcfOptionsPage::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                        : collect();
                @endphp
                @if($sidebarOptionsPages->count() > 1)
                    <a class="sidebar-item has-submenu {{ $optionsActive ? 'active expanded' : '' }}"
                       href="{{ route('admin.options.index') }}"
                       data-bs-target="#menuGeneralOptions"
                       aria-expanded="{{ $optionsActive ? 'true' : 'false' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        <span>General Settings</span>
                        <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    <div class="collapse sidebar-submenu {{ $optionsActive ? 'show' : '' }}" id="menuGeneralOptions" data-bs-parent="#adminSidebarAccordion">
                        <ul class="sidebar-submenu-list">
                            @foreach($sidebarOptionsPages as $optPage)
                                @php $isThisOpt = $optionsActive && (request()->route('slug') === $optPage->slug || (!request()->route('slug') && $loop->first)); @endphp
                                <li>
                                    <a href="{{ route('admin.options.index', ['slug' => $optPage->slug]) }}" class="sidebar-subitem {{ $isThisOpt ? 'active' : '' }}">
                                        <span class="subitem-bullet"></span>
                                        <span>{{ $optPage->menu_title ?: $optPage->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <a href="{{ route('admin.options.index') }}" class="sidebar-item {{ $optionsActive ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        <span>General Settings</span>
                    </a>
                @endif
                @endif

                @if(\App\Support\ModuleManager::canAccess('media'))
                <div class="sidebar-category">Assets &amp; Media</div>
                <a href="{{ route('admin.media.index') }}" class="sidebar-item {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Media Library</span>
                </a>
                @endif

                <div class="sidebar-category">Content Architecture</div>
                @if(\App\Support\ModuleManager::canAccess('pages'))
                <!-- Pages Module (Collapsible with All Pages & Add New Page) -->
                @php $pagesActive = request()->routeIs('admin.pages.*'); @endphp
                <a class="sidebar-item has-submenu {{ $pagesActive ? 'active expanded' : '' }}"
                   href="{{ route('admin.pages.index') }}"
                   data-bs-target="#menuPages"
                   aria-expanded="{{ $pagesActive ? 'true' : 'false' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Pages</span>
                    <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="collapse sidebar-submenu {{ $pagesActive ? 'show' : '' }}" id="menuPages" data-bs-parent="#adminSidebarAccordion">
                    <ul class="sidebar-submenu-list">
                        <li>
                            <a href="{{ route('admin.pages.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.pages.index') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>All Pages</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.pages.create') }}" class="sidebar-subitem {{ request()->routeIs('admin.pages.create') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Add New Page</span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endif

                @if(\App\Support\ModuleManager::canAccess('banners'))
                <!-- Banners -->
                @php $bannersActive = request()->routeIs('admin.banners.*'); @endphp
                <a class="sidebar-item has-submenu {{ $bannersActive ? 'active expanded' : '' }}"
                   href="{{ route('admin.banners.index') }}"
                   data-bs-target="#menuBanners"
                   aria-expanded="{{ $bannersActive ? 'true' : 'false' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 15 5-4 4 3 4-5 5 5"/></svg>
                    <span>Banners</span>
                    <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="collapse sidebar-submenu {{ $bannersActive ? 'show' : '' }}" id="menuBanners" data-bs-parent="#adminSidebarAccordion">
                    <ul class="sidebar-submenu-list">
                        <li>
                            <a href="{{ route('admin.banners.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.banners.index') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>All Banners</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.banners.create') }}" class="sidebar-subitem {{ request()->routeIs('admin.banners.create') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Add New Banner</span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endif

                @if(\App\Support\ModuleManager::canAccess('blog'))
                <!-- Blog Module (Collapsible with All Articles, Add New, Categories, Tags) -->
                @php $blogActive = request()->routeIs('admin.blog.*'); @endphp
                <a class="sidebar-item has-submenu {{ $blogActive ? 'active expanded' : '' }}"
                   href="{{ route('admin.blog.index') }}"
                   data-bs-target="#menuBlog"
                   aria-expanded="{{ $blogActive ? 'true' : 'false' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>Blog</span>
                    <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="collapse sidebar-submenu {{ $blogActive ? 'show' : '' }}" id="menuBlog" data-bs-parent="#adminSidebarAccordion">
                    <ul class="sidebar-submenu-list">
                        <li>
                            <a href="{{ route('admin.blog.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.blog.index') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>All Articles</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.blog.create') }}" class="sidebar-subitem {{ request()->routeIs('admin.blog.create') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Add New Article</span>
                            </a>
                        </li>
                        @if(\App\Support\ModuleManager::enabled('blog.categories'))
                        <li>
                            <a href="{{ route('admin.blog.categories') }}" class="sidebar-subitem {{ request()->routeIs('admin.blog.categories*') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Categories</span>
                            </a>
                        </li>
                        @endif
                        @if(\App\Support\ModuleManager::enabled('blog.tags'))
                        <li>
                            <a href="{{ route('admin.blog.tags') }}" class="sidebar-subitem {{ request()->routeIs('admin.blog.tags*') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Tags</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                @endif

                @if(\App\Support\ModuleManager::canAccess('testimonials'))
                <!-- Testimonials -->
                @php $testimonialsActive = request()->routeIs('admin.testimonials.*'); @endphp
                <a class="sidebar-item has-submenu {{ $testimonialsActive ? 'active expanded' : '' }}"
                   href="{{ route('admin.testimonials.index') }}"
                   data-bs-target="#menuTestimonials"
                   aria-expanded="{{ $testimonialsActive ? 'true' : 'false' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span>Testimonials</span>
                    <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="collapse sidebar-submenu {{ $testimonialsActive ? 'show' : '' }}" id="menuTestimonials" data-bs-parent="#adminSidebarAccordion">
                    <ul class="sidebar-submenu-list">
                        <li>
                            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.testimonials.index') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>All Testimonials</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.testimonials.create') }}" class="sidebar-subitem {{ request()->routeIs('admin.testimonials.create') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Add New Testimonial</span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endif

                @if(\App\Support\ModuleManager::canAccess('services'))
                <!-- Services Module (Collapsible with All Services, Add New Service, Categories) -->
                @php $servicesActive = request()->routeIs('admin.services.*'); @endphp
                <a class="sidebar-item has-submenu {{ $servicesActive ? 'active expanded' : '' }}"
                   href="{{ route('admin.services.index') }}"
                   data-bs-target="#menuServices"
                   aria-expanded="{{ $servicesActive ? 'true' : 'false' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span>Services</span>
                    <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="collapse sidebar-submenu {{ $servicesActive ? 'show' : '' }}" id="menuServices" data-bs-parent="#adminSidebarAccordion">
                    <ul class="sidebar-submenu-list">
                        <li>
                            <a href="{{ route('admin.services.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.services.index') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>All Services</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.services.create') }}" class="sidebar-subitem {{ request()->routeIs('admin.services.create') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Add New Service</span>
                            </a>
                        </li>
                        @if(\App\Support\ModuleManager::enabled('services.categories'))
                        <li>
                            <a href="{{ route('admin.services.categories') }}" class="sidebar-subitem {{ request()->routeIs('admin.services.categories') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Service Categories</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                @endif

                @if(\App\Support\ModuleManager::canAccess('menus'))
                <!-- Navigation Menus -->
                <a class="sidebar-item {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h8m-8 6h16"></path></svg>
                    <span>Navigation Menus</span>
                </a>
                @endif

                @if(\App\Support\ModuleManager::canAccess('faqs'))
                <!-- FAQs Module (Collapsible with All FAQs, Add New FAQ, Categories) -->
                @php $faqsActive = request()->routeIs('admin.faqs.*'); @endphp
                <a class="sidebar-item has-submenu {{ $faqsActive ? 'active expanded' : '' }}"
                   href="{{ route('admin.faqs.index') }}"
                   data-bs-target="#menuFaqs"
                   aria-expanded="{{ $faqsActive ? 'true' : 'false' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>FAQs</span>
                    <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="collapse sidebar-submenu {{ $faqsActive ? 'show' : '' }}" id="menuFaqs" data-bs-parent="#adminSidebarAccordion">
                    <ul class="sidebar-submenu-list">
                        <li>
                            <a href="{{ route('admin.faqs.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.faqs.index') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>All FAQs</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.faqs.create') }}" class="sidebar-subitem {{ request()->routeIs('admin.faqs.create') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Add New FAQ</span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endif

                @if(\App\Support\ModuleManager::canAccess('acf'))
                <div class="sidebar-category">Custom Fields</div>
                @php $acfActive = request()->routeIs('admin.acf.*'); @endphp
                <a class="sidebar-item has-submenu {{ $acfActive ? 'active expanded' : '' }}"
                   href="{{ route('admin.acf.index') }}"
                   data-bs-target="#menuAcf"
                   aria-expanded="{{ $acfActive ? 'true' : 'false' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2 1.5 3 3.5 3h9c2 0 3.5-1 3.5-3V7c0-2-1.5-3-3.5-3h-9C5.5 4 4 5 4 7zM9 9h6M9 13h4M9 17h2"></path></svg>
                    <span>ACF</span>
                    <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="collapse sidebar-submenu {{ $acfActive ? 'show' : '' }}" id="menuAcf" data-bs-parent="#adminSidebarAccordion">
                    <ul class="sidebar-submenu-list">
                        <li>
                            <a href="{{ route('admin.acf.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.acf.index') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Field Groups</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.acf.create') }}" class="sidebar-subitem {{ request()->routeIs('admin.acf.create') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Add New Group</span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endif

                @if(\App\Support\ModuleManager::canAccess('inquiries'))
                <div class="sidebar-category">Communications</div>
                <a class="sidebar-item {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}" href="{{ route('admin.inquiries.index') }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span>Leads</span>
                </a>
                @endif

                <div class="sidebar-category">System Settings</div>
                @if(auth()->user()?->isSuperAdmin())
                    <a class="sidebar-item {{ request()->routeIs('admin.modules.*') ? 'active' : '' }}" href="{{ route('admin.modules.index') }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Module Manager</span>
                    </a>
                @endif
                @php $settingsActive = request()->routeIs('admin.settings.*') || request()->routeIs('admin.smtp.*') || request()->routeIs('admin.profile.*'); @endphp
                <a class="sidebar-item has-submenu {{ $settingsActive ? 'active expanded' : '' }}"
                   href="{{ route('admin.settings.index') }}"
                   data-bs-target="#menuSettings"
                   aria-expanded="{{ $settingsActive ? 'true' : 'false' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>Settings &amp; Info</span>
                    <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="collapse sidebar-submenu {{ $settingsActive ? 'show' : '' }}" id="menuSettings" data-bs-parent="#adminSidebarAccordion">
                    <ul class="sidebar-submenu-list">
                        @if(\App\Support\ModuleManager::canAccess('settings'))
                        <li>
                            <a href="{{ route('admin.settings.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Website Settings</span>
                            </a>
                        </li>
                        @endif
                        @if(\App\Support\ModuleManager::canAccess('smtp'))
                        <li>
                            <a href="{{ route('admin.smtp.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.smtp.*') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>SMTP Settings</span>
                            </a>
                        </li>
                        @endif
                        <li>
                            <a href="{{ route('admin.profile.show') }}" class="sidebar-subitem {{ request()->routeIs('admin.profile.show') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>My Profile</span>
                            </a>
                        </li>
                    </ul>
                </div>

                @if(auth()->user()?->isSuperAdmin())
                @php $usersActive = request()->routeIs('admin.users.*'); @endphp
                <a class="sidebar-item has-submenu {{ $usersActive ? 'active expanded' : '' }}"
                   href="{{ route('admin.users.index') }}"
                   data-bs-target="#menuUsers"
                   aria-expanded="{{ $usersActive ? 'true' : 'false' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span>Users &amp; Roles</span>
                    <svg class="sidebar-chevron" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <div class="collapse sidebar-submenu {{ $usersActive ? 'show' : '' }}" id="menuUsers" data-bs-parent="#adminSidebarAccordion">
                    <ul class="sidebar-submenu-list">
                        <li>
                            <a href="{{ route('admin.users.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>All Users</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users.create') }}" class="sidebar-subitem {{ request()->routeIs('admin.users.create') ? 'active' : '' }}">
                                <span class="subitem-bullet"></span>
                                <span>Add New User</span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endif
            </div>

            <div class="sidebar-footer">
                <a href="{{ route('home') }}" target="_blank" class="sidebar-item m-0">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span>View Public Website</span>
                    <span class="ms-auto small">&nearr;</span>
                </a>
            </div>
        </aside>

        <!-- Main Body -->
        <div class="admin-main">
            <!-- Topbar -->
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" id="sidebarToggle" aria-label="Toggle navigation" aria-controls="adminSidebar">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h5 class="m-0 fw-bold">@yield('page-title', 'Overview')</h5>
                    </div>


                </div>

                <div class="d-flex align-items-center gap-2">
                    <!-- Quick Add Dropdown -->
                    <div class="dropdown d-none d-sm-block">
                        <button class="btn btn-sm btn-outline-brand dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown">
                            <span>+ Quick Action</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item py-2 small" href="{{ route('admin.media.index') }}">+ Upload Media Asset</a></li>
                            <li><a class="dropdown-item py-2 small" href="{{ route('admin.menus.index') }}">+ Manage Menus</a></li>
                            <li><a class="dropdown-item py-2 small" href="{{ route('admin.acf.create') }}">+ New ACF Field Group</a></li>
                            <li><a class="dropdown-item py-2 small" href="{{ route('admin.faqs.create') }}">+ New FAQ Entry</a></li>
                            <li><a class="dropdown-item py-2 small" href="{{ route('admin.pages.index') }}">Edit Page Content</a></li>
                        </ul>
                    </div>

                    <!-- Live Website Link Button -->
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-light border d-none d-md-inline-flex align-items-center gap-1 text-secondary">
                        <span class="small fw-semibold">Live Site</span>
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>

                    <a href="{{ request()->fullUrl() }}" class="btn admin-toolbar-button" aria-label="Refresh page" title="Refresh page">
                        @include('admin.partials.toolbar-icon', ['icon' => 'refresh'])
                    </a>
                    <button type="button" class="btn admin-toolbar-button" aria-label="Search CMS" title="Search CMS (Ctrl+K)"
                            data-bs-toggle="modal" data-bs-target="#adminSearchModal">
                        @include('admin.partials.toolbar-icon', ['icon' => 'search'])
                    </button>
                    <button type="button" class="btn admin-toolbar-button" id="themeToggle" title="Toggle dark mode"
                            aria-label="Toggle dark mode" aria-pressed="{{ $displayMode === 'dark' ? 'true' : 'false' }}">
                        <span data-theme-icon="light" @if($displayMode === 'dark') hidden @endif>@include('admin.partials.toolbar-icon', ['icon' => 'sun'])</span>
                        <span data-theme-icon="dark" @if($displayMode === 'light') hidden @endif>@include('admin.partials.toolbar-icon', ['icon' => 'moon'])</span>
                    </button>
                    <a href="{{ route('admin.profile.show', ['tab' => 'appearance']) }}" class="btn admin-toolbar-button"
                       aria-label="Appearance" title="Appearance">
                        @include('admin.partials.toolbar-icon', ['icon' => 'palette'])
                    </a>

                    <!-- Vuexy-Style Notification Dropdown -->
                    @php
                        $unreadNotificationsCount = $account->notify_inquiries === false ? 0 : \App\Models\Inquiry::where('status', 'new')->count();
                        $notificationInquiries = $account->notify_inquiries === false ? collect() : \App\Models\Inquiry::latest()->take(5)->get();
                    @endphp
                    <div class="dropdown">
                        <button class="btn admin-toolbar-button admin-notification-toggle position-relative d-inline-flex align-items-center justify-content-center" 
                                type="button" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false"
                                title="Notifications" aria-label="Notifications">
                            <svg width="24" height="24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            @if($unreadNotificationsCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; padding: 0.25em 0.5em;">
                                    {{ $unreadNotificationsCount }}
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-lg p-0 vuexy-notification-dropdown" style="width: 340px; border-radius: 10px; border: 1px solid var(--apex-card-border);">
                            <div class="d-flex align-items-center justify-content-between p-3 border-bottom bg-light-subtle rounded-top">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="m-0 fw-bold">Notification</h6>
                                    <span class="badge bg-danger-subtle text-danger rounded-pill fw-semibold" style="font-size: 0.72rem;">{{ $unreadNotificationsCount }} New</span>
                                </div>
                                <a href="{{ route('admin.inquiries.index') }}" class="text-muted small text-decoration-none" title="All inquiries">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </a>
                            </div>
                            <div class="notification-list" style="max-height: 290px; overflow-y: auto;">
                                @forelse($notificationInquiries as $inq)
                                    <a href="{{ route('admin.inquiries.show', $inq->id) }}" class="d-flex align-items-start gap-3 p-3 border-bottom text-decoration-none text-dark notification-item {{ $inq->status === 'new' ? 'bg-light' : '' }}">
                                        <div class="notification-avatar rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold text-white shadow-sm" 
                                             style="width: 36px; height: 36px; font-size: 0.8rem; background: {{ $inq->status === 'new' ? 'linear-gradient(135deg, #143e38, #2a6f65)' : '#6c757d' }};">
                                            {{ strtoupper(substr($inq->name, 0, 2)) }}
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="fw-semibold small text-truncate" style="max-width: 170px;">{{ $inq->name }}</div>
                                                <small class="text-muted" style="font-size: 0.7rem;">{{ $inq->created_at->diffForHumans(null, true) }}</small>
                                            </div>
                                            <div class="text-muted small text-truncate mt-1" style="font-size: 0.75rem;">
                                                {{ $inq->service_requested ?? Str::limit($inq->message, 35) }}
                                            </div>
                                        </div>
                                        @if($inq->status === 'new')
                                            <span class="rounded-circle bg-primary flex-shrink-0 align-self-center" style="width: 7px; height: 7px;"></span>
                                        @endif
                                    </a>
                                @empty
                                    <div class="p-4 text-center text-muted small">
                                        {{ $account->notify_inquiries === false ? 'Lead alerts are off' : 'No recent inquiries' }}
                                    </div>
                                @endforelse
                            </div>
                            <div class="p-2 border-top bg-light-subtle rounded-bottom">
                                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-brand w-100 py-2 fw-semibold" style="border-radius: 6px;">
                                    View all notifications
                                </a>
                            </div>
                        </div>
                    </div>

                    @include('admin.partials.account-menu')
                </div>
            </header>

            <!-- Page Content View -->
            @yield('page-banner')
            <main class="p-3 p-md-4 @yield('main-class')">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <div class="d-flex align-items-center gap-2">
                            <span>✔</span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <ul class="m-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @include('admin.partials.modals')
    @include('admin.partials.search')

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle for Mobile
        const sidebar = document.getElementById('adminSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');

        if (sidebarToggle && sidebar && backdrop) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('d-none');
            });
            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('show');
                backdrop.classList.add('d-none');
            });
        }

        // Dark/Light Mode Theme Toggle
        const themeToggle = document.getElementById('themeToggle');
        themeToggle?.addEventListener('click', async () => {
            const root = document.documentElement;
            const displayMode = root.dataset.bsTheme === 'dark' ? 'light' : 'dark';

            themeToggle.disabled = true;
            try {
                const response = await fetch(@json(route('admin.profile.appearance')), {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({ display_mode: displayMode }),
                });

                if (!response.ok) {
                    throw new Error('Unable to save display mode');
                }

                root.dataset.bsTheme = displayMode;
                themeToggle.querySelectorAll('[data-theme-icon]').forEach(icon => {
                    icon.hidden = icon.dataset.themeIcon !== displayMode;
                });
                themeToggle.setAttribute('aria-pressed', String(displayMode === 'dark'));
                const modeInput = document.querySelector(`[name="display_mode"][value="${displayMode}"]`);
                if (modeInput) modeInput.checked = true;
            } catch {
                showAdminToast('Unable to save display mode.', 'danger');
            } finally {
                themeToggle.disabled = false;
            }
        });

        // Sync Collapsible Menu Chevrons (clicking chevron toggles submenu; clicking module link navigates to listing)
        document.querySelectorAll('.sidebar-item.has-submenu .sidebar-chevron').forEach(chevron => {
            chevron.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const link = this.closest('.sidebar-item.has-submenu');
                const targetSelector = link?.getAttribute('data-bs-target');
                const collapseEl = targetSelector ? document.querySelector(targetSelector) : null;
                if (collapseEl && window.bootstrap) {
                    window.bootstrap.Collapse.getOrCreateInstance(collapseEl).toggle();
                }
            });
        });

        document.querySelectorAll('.sidebar-submenu').forEach(collapseEl => {
            collapseEl.addEventListener('show.bs.collapse', function () {
                const trigger = document.querySelector(`[data-bs-target="#${this.id}"], [href="#${this.id}"]`);
                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'true');
                    trigger.classList.add('expanded');
                }
            });
            collapseEl.addEventListener('hide.bs.collapse', function () {
                const trigger = document.querySelector(`[data-bs-target="#${this.id}"], [href="#${this.id}"]`);
                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.classList.remove('expanded');
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
