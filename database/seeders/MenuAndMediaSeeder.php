<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class MenuAndMediaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Main Header Navigation Menu
        $headerMenu = Menu::updateOrCreate(
            ['slug' => 'main-navigation'],
            [
                'name' => 'Main Navigation',
                'location' => 'header',
                'is_active' => true,
            ]
        );

        // Delete existing items for clean setup
        $headerMenu->items()->delete();

        $homePage = Page::where('slug', 'home')->first();
        $aboutPage = Page::where('slug', 'about')->first();
        $approachPage = Page::where('slug', 'our-approach')->first();
        $faqsPage = Page::where('slug', 'faqs')->first();
        $contactPage = Page::where('slug', 'contact')->first();
        $privacyPage = Page::where('slug', 'privacy')->first();

        $accomService = Service::where('slug', 'accommodation-support')->first();
        $cleanService = Service::where('slug', 'cleaning')->first();

        $order = 1;
        // Home
        MenuItem::create([
            'menu_id' => $headerMenu->id,
            'title' => 'Home',
            'url' => '/',
            'type' => 'page',
            'model_type' => 'Page',
            'model_id' => $homePage?->id,
            'sort_order' => $order++,
        ]);

        // About
        MenuItem::create([
            'menu_id' => $headerMenu->id,
            'title' => 'About Us',
            'url' => '/about',
            'type' => 'page',
            'model_type' => 'Page',
            'model_id' => $aboutPage?->id,
            'sort_order' => $order++,
        ]);

        // Services (Parent item)
        $servicesParent = MenuItem::create([
            'menu_id' => $headerMenu->id,
            'title' => 'Our Services',
            'url' => '#services',
            'type' => 'custom',
            'sort_order' => $order++,
        ]);

        // Services Submenus!
        MenuItem::create([
            'menu_id' => $headerMenu->id,
            'parent_id' => $servicesParent->id,
            'title' => 'Accommodation Support',
            'url' => '/services/accommodation-support',
            'type' => 'service',
            'model_type' => 'Service',
            'model_id' => $accomService?->id,
            'sort_order' => 1,
        ]);

        MenuItem::create([
            'menu_id' => $headerMenu->id,
            'parent_id' => $servicesParent->id,
            'title' => 'Cleaning Services',
            'url' => '/services/cleaning',
            'type' => 'service',
            'model_type' => 'Service',
            'model_id' => $cleanService?->id,
            'sort_order' => 2,
        ]);

        // Approach
        MenuItem::create([
            'menu_id' => $headerMenu->id,
            'title' => 'Our Approach',
            'url' => '/our-approach',
            'type' => 'page',
            'model_type' => 'Page',
            'model_id' => $approachPage?->id,
            'sort_order' => $order++,
        ]);

        // FAQs
        MenuItem::create([
            'menu_id' => $headerMenu->id,
            'title' => 'FAQs',
            'url' => '/faqs',
            'type' => 'page',
            'model_type' => 'Page',
            'model_id' => $faqsPage?->id,
            'sort_order' => $order++,
        ]);

        // Contact
        MenuItem::create([
            'menu_id' => $headerMenu->id,
            'title' => 'Contact',
            'url' => '/contact',
            'type' => 'page',
            'model_type' => 'Page',
            'model_id' => $contactPage?->id,
            'sort_order' => $order++,
        ]);

        // 2. Footer Quick Links Menu
        $footerMenu = Menu::updateOrCreate(
            ['slug' => 'footer-quick-links'],
            [
                'name' => 'Footer Quick Links',
                'location' => 'footer_quick',
                'is_active' => true,
            ]
        );
        $footerMenu->items()->delete();
        $fOrder = 1;
        foreach ([
            ['title' => 'Home', 'url' => '/', 'model_id' => $homePage?->id],
            ['title' => 'About Us', 'url' => '/about', 'model_id' => $aboutPage?->id],
            ['title' => 'Our Approach', 'url' => '/our-approach', 'model_id' => $approachPage?->id],
            ['title' => 'FAQs', 'url' => '/faqs', 'model_id' => $faqsPage?->id],
            ['title' => 'Contact', 'url' => '/contact', 'model_id' => $contactPage?->id],
            ['title' => 'Privacy Policy', 'url' => '/privacy', 'model_id' => $privacyPage?->id],
        ] as $item) {
            MenuItem::create([
                'menu_id' => $footerMenu->id,
                'title' => $item['title'],
                'url' => $item['url'],
                'type' => 'page',
                'model_type' => 'Page',
                'model_id' => $item['model_id'],
                'sort_order' => $fOrder++,
            ]);
        }

        // 3. Footer Services Menu
        $footerServicesMenu = Menu::updateOrCreate(
            ['slug' => 'footer-services'],
            [
                'name' => 'Footer Services',
                'location' => 'footer_services',
                'is_active' => true,
            ]
        );
        $footerServicesMenu->items()->delete();
        MenuItem::create([
            'menu_id' => $footerServicesMenu->id,
            'title' => 'Accommodation Support',
            'url' => '/services/accommodation-support',
            'type' => 'service',
            'model_type' => 'Service',
            'model_id' => $accomService?->id,
            'sort_order' => 1,
        ]);
        MenuItem::create([
            'menu_id' => $footerServicesMenu->id,
            'title' => 'Cleaning Services',
            'url' => '/services/cleaning',
            'type' => 'service',
            'model_type' => 'Service',
            'model_id' => $cleanService?->id,
            'sort_order' => 2,
        ]);

        // 4. Seed Media Library with existing stock assets
        $superadmin = User::where('role', 'superadmin')->first();
        $initialMedia = [
            [
                'filename' => 'sayo.svg',
                'original_name' => 'sayo.svg',
                'title' => 'Sayo logo and site icon',
                'path' => 'frontend/assets/images/sayo.svg',
                'mime_type' => 'image/svg+xml',
                'size' => 1024,
                'dimensions' => '48x48',
                'alt_text' => 'Sayo Bright Future Support brand mark',
            ],
            [
                'filename' => 'hero.jpg',
                'original_name' => 'hero.jpg',
                'title' => 'Hero Banner Photo',
                'path' => 'frontend/assets/images/hero.jpg',
                'mime_type' => 'image/jpeg',
                'size' => 148520,
                'dimensions' => '1200x800',
                'alt_text' => 'A support worker greets an older woman at home',
            ],
            [
                'filename' => 'welcome.jpg',
                'original_name' => 'welcome.jpg',
                'title' => 'Welcome Living Room',
                'path' => 'frontend/assets/images/welcome.jpg',
                'mime_type' => 'image/jpeg',
                'size' => 198420,
                'dimensions' => '1000x667',
                'alt_text' => 'Two women smiling together on a living room sofa',
            ],
            [
                'filename' => 'detail.jpg',
                'original_name' => 'detail.jpg',
                'title' => 'Detail Sofa & Leafy Plants',
                'path' => 'frontend/assets/images/detail.jpg',
                'mime_type' => 'image/jpeg',
                'size' => 125300,
                'dimensions' => '800x600',
                'alt_text' => 'A sunlit sofa with cushions beside leafy plants',
            ],
            [
                'filename' => 'approach.jpg',
                'original_name' => 'approach.jpg',
                'title' => 'Support Care Interaction',
                'path' => 'frontend/assets/images/approach.jpg',
                'mime_type' => 'image/jpeg',
                'size' => 165400,
                'dimensions' => '900x600',
                'alt_text' => 'A support worker offers a steadying hand to a woman at home',
            ],
            [
                'filename' => 'comfort.jpg',
                'original_name' => 'comfort.jpg',
                'title' => 'Comfort Living Space',
                'path' => 'frontend/assets/images/comfort.jpg',
                'mime_type' => 'image/jpeg',
                'size' => 184300,
                'dimensions' => '1200x700',
                'alt_text' => 'Sunlight falls across a sofa beside a window overlooking Melbourne',
            ],
        ];

        foreach ($initialMedia as $mediaData) {
            Media::updateOrCreate(
                ['filename' => $mediaData['filename']],
                array_merge($mediaData, [
                    'disk' => 'public',
                    'user_id' => $superadmin?->id,
                ])
            );
        }
    }
}
