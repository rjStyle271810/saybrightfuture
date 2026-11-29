<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DocumentationController extends Controller
{
    public function index(Request $request)
    {
        $currentSection = $request->query('section', 'introduction');

        $sections = [
            'introduction' => [
                'title' => 'Introduction & Architecture',
                'icon' => '🚀',
                'description' => 'Overview of Sayo Bright Future CMS framework, architecture, and technology stack.',
            ],
            'quick-start' => [
                'title' => 'Quick Start & Installation',
                'icon' => '⚡',
                'description' => 'Local setup with PHP 8.3, MySQL, Apache, and Artisan development commands.',
            ],
            'theme-customizer' => [
                'title' => 'Theme Customizer & Appearance',
                'icon' => '🎨',
                'description' => 'Two logo brand colors, 10 solid color presets, 10 modern gradients, and light/dark modes.',
            ],
            'pages-templates' => [
                'title' => 'Website Pages & Blade Templates',
                'icon' => '📄',
                'description' => 'Managing 8 core website pages, template inheritance, and dynamic component rendering.',
            ],
            'services-categories' => [
                'title' => 'Services & Categorization',
                'icon' => '📦',
                'description' => 'Accommodation support and cleaning services with category management.',
            ],
            'acf-engine' => [
                'title' => 'ACF',
                'icon' => '🗂️',
                'description' => 'Custom field groups, repeaters, location rules, and get_field() helper methods.',
            ],
            'menus-navigation' => [
                'title' => 'Dynamic Navigation Menus',
                'icon' => '🧭',
                'description' => 'Drag-and-drop menu builder, nested submenus, and dynamic footer menu titles.',
            ],
            'media-library' => [
                'title' => 'Media Library & WebP Cropper',
                'icon' => '🖼️',
                'description' => 'Automatic WebP conversion via PHP GD, Cropper.js studio, and media picker modal.',
            ],
            'seo-social' => [
                'title' => 'SEO Engine & OpenGraph Previews',
                'icon' => '🔍',
                'description' => 'Live Google SERP preview, meta tags, OpenGraph sharing, Twitter cards, and sitemaps.',
            ],
            'security-rbac' => [
                'title' => 'Security, RBAC & Soft Deletes',
                'icon' => '🛡️',
                'description' => '5 role levels, CSRF protection, rate limiting, and trash and restore.',
            ],
            'inquiries-api' => [
                'title' => 'Leads, Inquiries & REST API',
                'icon' => '📬',
                'description' => 'Public lead capture forms, JSON submission API, status workflows, and CSV export.',
            ],
        ];

        return view('admin.documentation.index', compact('sections', 'currentSection'));
    }
}
