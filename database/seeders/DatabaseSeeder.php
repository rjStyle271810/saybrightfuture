<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Setting;
use App\Models\Page;
use App\Models\Service;
use App\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed 10 Development Users
        $password = Hash::make('Secret123!');

        $users = [
            ['name' => 'Development Superadmin', 'email' => 'superadmin@saybrightfuture.test', 'role' => 'superadmin'],
            ['name' => 'Development Admin', 'email' => 'admin@saybrightfuture.test', 'role' => 'admin'],
            ['name' => 'Development Editor One', 'email' => 'editor1@saybrightfuture.test', 'role' => 'editor'],
            ['name' => 'Development Editor Two', 'email' => 'editor2@saybrightfuture.test', 'role' => 'editor'],
            ['name' => 'Development Author One', 'email' => 'author1@saybrightfuture.test', 'role' => 'author'],
            ['name' => 'Development Author Two', 'email' => 'author2@saybrightfuture.test', 'role' => 'author'],
            ['name' => 'Development Subscriber One', 'email' => 'subscriber1@saybrightfuture.test', 'role' => 'subscriber'],
            ['name' => 'Development Subscriber Two', 'email' => 'subscriber2@saybrightfuture.test', 'role' => 'subscriber'],
            ['name' => 'Development Subscriber Three', 'email' => 'subscriber3@saybrightfuture.test', 'role' => 'subscriber'],
            ['name' => 'Development Subscriber Four', 'email' => 'subscriber4@saybrightfuture.test', 'role' => 'subscriber'],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => $password,
                    'role' => $userData['role'],
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
        }

        // 2. Seed Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'Sayo Bright Future Support', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'Supporting Better Living, Every Day.', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_intro', 'value' => 'Thoughtful accommodation support and professional cleaning services to help create comfortable, welcoming spaces.', 'group' => 'general', 'type' => 'textarea'],
            ['key' => 'contact_phone', 'value' => '0402 933 561', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_phone_raw', 'value' => '+61402933561', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_email', 'value' => 'info@sayobrightfuture.com.au', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => 'Caroline Springs, VIC 3336, Australia', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'abn', 'value' => '95 688 625 845', 'group' => 'business', 'type' => 'text'],
            ['key' => 'acn', 'value' => '688 625 845', 'group' => 'business', 'type' => 'text'],
            ['key' => 'service_area', 'value' => 'Caroline Springs & Greater Melbourne Western Suburbs', 'group' => 'business', 'type' => 'text'],
            ['key' => 'operating_hours', 'value' => 'Monday - Friday: 8:00 AM - 6:00 PM', 'group' => 'business', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 3. Seed Services
        Service::updateOrCreate(
            ['slug' => 'accommodation-support'],
            [
                'title' => 'Accommodation Support',
                'category' => 'accommodation',
                'short_description' => 'Reliable, respectful support for participants and families navigating daily living and home environments.',
                'full_description' => 'Our accommodation support is designed around individual needs, routines, and personal goals. We assist with daily personal activities, building life skills, establishing comfortable household rhythms, and creating safe, empowering environments where participants feel truly at home.',
                'features' => [
                    'Personalized daily living assistance',
                    'Skill development and independence encouragement',
                    'Safe and welcoming home environment support',
                    'Flexible scheduling and attentive support workers'
                ],
                'icon' => 'home',
                'image' => 'frontend/assets/images/accommodation.jpg',
                'status' => 'published',
                'sort_order' => 1,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'cleaning-services'],
            [
                'title' => 'Professional Cleaning Services',
                'category' => 'cleaning',
                'short_description' => 'Thorough, respectful residential and specialised cleaning to keep living spaces hygienic and fresh.',
                'full_description' => 'A clean home fosters well-being and peace of mind. We provide meticulous routine cleaning, deep kitchen and bathroom sanitization, floor care, and tailored cleaning sessions that adapt seamlessly to participants and client preferences.',
                'features' => [
                    'Detailed surface cleaning and sanitization',
                    'Kitchen, bathroom, and living area care',
                    'Eco-friendly and participant-safe cleaning products',
                    'Consistent and trustworthy cleaning staff'
                ],
                'icon' => 'sparkles',
                'image' => 'frontend/assets/images/cleaning.jpg',
                'status' => 'published',
                'sort_order' => 2,
            ]
        );

        // 4. Seed FAQs
        $faqs = [
            [
                'question' => 'Where are your services based?',
                'answer' => 'We are based in Caroline Springs, Victoria, and provide accommodation support and cleaning services throughout the western suburbs of Melbourne.',
                'category' => 'general',
                'sort_order' => 1,
            ],
            [
                'question' => 'How do I get started with accommodation support?',
                'answer' => 'You can reach out through our contact form or phone us directly on 0402 933 561. We will arrange an initial discussion to understand your requirements, preferences, and how we can best support you.',
                'category' => 'accommodation',
                'sort_order' => 2,
            ],
            [
                'question' => 'Are your cleaning products safe for sensitive individuals?',
                'answer' => 'Yes. We choose gentle, effective cleaning supplies and can work with specific product preferences or allergies requested by participants or families.',
                'category' => 'cleaning',
                'sort_order' => 3,
            ],
            [
                'question' => 'Can we customize our service schedule?',
                'answer' => 'Absolutely. We offer flexible scheduling ranging from regular weekly or fortnightly visits to specialized periodic sessions suited to your routine.',
                'category' => 'general',
                'sort_order' => 4,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }

        // 5. Seed Pages
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Supporting Better Living, Every Day.',
                'subtitle' => 'Support & cleaning in Victoria',
                'content' => 'Thoughtful accommodation support and professional cleaning services to help create comfortable, welcoming spaces.',
                'template' => 'home',
                'status' => 'published',
                'meta_title' => 'Accommodation Support & Cleaning in Caroline Springs | Sayo Bright Future Support',
                'meta_description' => 'Sayo Bright Future Support offers practical accommodation support and professional cleaning services from Caroline Springs, Victoria. Call 0402 933 561.',
                'sort_order' => 1,
            ],
            [
                'slug' => 'about',
                'title' => 'About Sayo Bright Future Support',
                'subtitle' => 'Our Mission & Commitment',
                'content' => 'We believe everyone deserves thoughtful, dependable care and living environments that uplift everyday life.',
                'template' => 'about',
                'status' => 'published',
                'meta_title' => 'About Us | Sayo Bright Future Support',
                'meta_description' => 'Learn more about Sayo Bright Future Support, our values, our team, and our commitment to caring for participants and spaces in Victoria.',
                'sort_order' => 2,
            ],
            [
                'slug' => 'accommodation-support',
                'title' => 'Accommodation Support',
                'subtitle' => 'Empowering Daily Living',
                'content' => 'Practical and compassionate assistance that supports independence and comforts at home.',
                'template' => 'service',
                'status' => 'published',
                'meta_title' => 'Accommodation Support Services | Sayo Bright Future Support',
                'meta_description' => 'Personalized accommodation support designed to build independence, confidence, and peace of mind at home.',
                'sort_order' => 3,
            ],
            [
                'slug' => 'cleaning-services',
                'title' => 'Professional Cleaning Services',
                'subtitle' => 'Hygienic, Fresh & Respectful Care',
                'content' => 'Detailed residential and participant-focused cleaning that leaves every corner shining.',
                'template' => 'service',
                'status' => 'published',
                'meta_title' => 'Professional Cleaning Services | Sayo Bright Future Support',
                'meta_description' => 'High quality residential and participant cleaning services in Caroline Springs and Western Melbourne.',
                'sort_order' => 4,
            ],
            [
                'slug' => 'our-approach',
                'title' => 'Our Thoughtful Approach',
                'subtitle' => 'Care Grounded in Respect',
                'content' => 'We listen first, collaborate openly, and shape every service around genuine personal preferences.',
                'template' => 'approach',
                'status' => 'published',
                'meta_title' => 'Our Approach | Sayo Bright Future Support',
                'meta_description' => 'Discover our person-first approach to support, cleaning, and participant well-being.',
                'sort_order' => 5,
            ],
            [
                'slug' => 'faqs',
                'title' => 'Frequently Asked Questions',
                'subtitle' => 'Common Questions & Clear Answers',
                'content' => 'Find clear information about our service areas, booking, scheduling, and tailored support.',
                'template' => 'faqs',
                'status' => 'published',
                'meta_title' => 'Frequently Asked Questions | Sayo Bright Future Support',
                'meta_description' => 'Answers to common questions regarding our accommodation support and cleaning services.',
                'sort_order' => 6,
            ],
            [
                'slug' => 'contact',
                'title' => 'Get in Touch with Our Team',
                'subtitle' => 'We Are Here to Help',
                'content' => 'Send us an enquiry or call 0402 933 561 to discuss how we can support you.',
                'template' => 'contact',
                'status' => 'published',
                'meta_title' => 'Contact Us | Sayo Bright Future Support',
                'meta_description' => 'Reach out to Sayo Bright Future Support in Caroline Springs, Victoria for enquiries and service bookings.',
                'sort_order' => 7,
            ],
            [
                'slug' => 'privacy',
                'title' => 'Privacy Policy',
                'subtitle' => 'How We Handle Your Information',
                'content' => 'Your privacy and data security are central to how we conduct our services.',
                'template' => 'privacy',
                'status' => 'published',
                'meta_title' => 'Privacy Policy | Sayo Bright Future Support',
                'meta_description' => 'Privacy Policy for Sayo Bright Future Support Pty Ltd.',
                'sort_order' => 8,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }

        $this->call(BlogSeeder::class);
        $this->call(BannerAcfSeeder::class);
    }
}
