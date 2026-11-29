<?php

namespace App\Support;

use App\Models\Setting;

class ModuleManager
{
    public static function definitions(): array
    {
        return [
            'services' => [
                'label' => 'Services',
                'description' => 'Manage services, service pages, and service categories.',
                'features' => [
                    'services.categories' => 'Service Categories',
                    'services.featured_image' => 'Featured Image',
                    'services.banner_image' => 'Banner Image',
                    'services.gallery' => 'Gallery Images',
                    'services.seo' => 'SEO & Social Media',
                ],
            ],
            'blog' => [
                'label' => 'Blog & Articles',
                'description' => 'Manage blog articles, categories, and tags.',
                'features' => [
                    'blog.categories' => 'Blog Categories',
                    'blog.tags' => 'Blog Tags',
                    'blog.featured_image' => 'Featured Image',
                    'blog.banner_image' => 'Banner Image',
                ],
            ],
            'pages' => [
                'label' => 'Pages',
                'description' => 'Manage static and dynamic CMS pages.',
                'features' => [
                    'pages.banner_image' => 'Banner Image',
                    'pages.seo' => 'SEO & Social Media',
                ],
            ],
            'banners' => [
                'label' => 'Home Banners',
                'description' => 'Manage homepage hero banner slides.',
                'features' => [],
            ],
            'testimonials' => [
                'label' => 'Testimonials',
                'description' => 'Manage client testimonials.',
                'features' => [],
            ],
            'faqs' => [
                'label' => 'FAQs',
                'description' => 'Manage frequently asked questions and the /faqs page.',
                'features' => [],
            ],
            'media' => [
                'label' => 'Media Library',
                'description' => 'Manage uploaded images, files, and media picker.',
                'features' => [],
            ],
            'menus' => [
                'label' => 'Navigation Menus',
                'description' => 'Manage header and footer navigation menus.',
                'features' => [],
            ],
            'acf' => [
                'label' => 'Custom Fields (ACF)',
                'description' => 'Manage ACF field groups and custom field builder.',
                'features' => [],
            ],
            'inquiries' => [
                'label' => 'Leads & Inquiries',
                'description' => 'Manage contact form submissions and lead exports.',
                'features' => [],
            ],
            'options' => [
                'label' => 'General Settings',
                'description' => 'Manage global site options, header, footer, and authentication pages.',
                'features' => [],
            ],
            'settings' => [
                'label' => 'Website Settings',
                'description' => 'Manage core website settings and configuration.',
                'features' => [],
            ],
            'smtp' => [
                'label' => 'SMTP / Email Settings',
                'description' => 'Configure dynamic SMTP server credentials and email notifications.',
                'features' => [],
            ],
            'documentation' => [
                'label' => 'Documentation',
                'description' => 'View CMS architecture and usage documentation.',
                'features' => [],
            ],
        ];
    }

    public static function all(): array
    {
        $req = request();
        if ($req->attributes->has('sbf_module_settings')) {
            return $req->attributes->get('sbf_module_settings');
        }

        $defaults = [];
        foreach (self::definitions() as $moduleKey => $meta) {
            $defaults[$moduleKey] = true;
            foreach ($meta['features'] as $featureKey => $label) {
                $defaults[$featureKey] = true;
            }
        }

        $stored = [];
        try {
            $raw = Setting::where('key', 'module_settings')->value('value');
            if (is_string($raw) && $raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $stored = $decoded;
                }
            }
        } catch (\Throwable $e) {
            $stored = [];
        }

        $merged = [];
        foreach ($defaults as $key => $defaultVal) {
            $merged[$key] = array_key_exists($key, $stored) ? (bool) $stored[$key] : $defaultVal;
        }

        $req->attributes->set('sbf_module_settings', $merged);

        return $merged;
    }

    public static function enabled(string $key): bool
    {
        $all = self::all();
        if (str_contains($key, '.')) {
            [$parent] = explode('.', $key, 2);
            if (array_key_exists($parent, $all) && !$all[$parent]) {
                return false;
            }
        }

        return $all[$key] ?? true;
    }

    public static function canAccess(string $key): bool
    {
        if (!self::enabled($key)) {
            return false;
        }

        $user = auth()->user();
        if ($user && method_exists($user, 'canAccessModule')) {
            return $user->canAccessModule($key);
        }

        return true;
    }

    public static function save(array $submitted): void
    {
        $normalized = [];
        foreach (self::definitions() as $moduleKey => $meta) {
            $normalized[$moduleKey] = !empty($submitted[$moduleKey]);
            foreach ($meta['features'] as $featureKey => $label) {
                $normalized[$featureKey] = !empty($submitted[$featureKey]);
            }
        }

        Setting::updateOrCreate(
            ['key' => 'module_settings'],
            ['value' => json_encode($normalized), 'group' => 'system']
        );

        request()->attributes->set('sbf_module_settings', $normalized);
    }
}
