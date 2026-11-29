<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\SectionPost;
use Illuminate\Database\Seeder;

class HomepageBannerSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            'frontend/assets/images/hero.jpg' => ['Support at Home', 'A support worker greets a woman at home'],
            'frontend/assets/images/cleaning.jpg' => ['Home Cleaning', 'A woman wipes a kitchen counter'],
            'frontend/assets/images/comfort.jpg' => ['Comfortable Living Space', 'Sunlight falls across a living room sofa'],
        ];

        foreach ($images as $path => [$title, $alt]) {
            [$width, $height] = getimagesize(public_path($path));
            Media::firstOrCreate(['path' => $path], [
                'title' => $title, 'alt_text' => $alt, 'filename' => basename($path),
                'original_name' => basename($path), 'mime_type' => 'image/jpeg',
                'disk' => 'public', 'size' => filesize(public_path($path)), 'dimensions' => "{$width}x{$height}",
            ]);
        }

        $banners = [
            ['support-at-home', 'Accommodation support', 'Support for everyday living',
                'Tell us what matters at home. We’ll talk through your routines, preferences and the practical support you’re looking for.',
                'frontend/assets/images/hero.jpg', 'Explore accommodation support', '/services/accommodation-support', 'Support that starts with you'],
            ['home-cleaning', 'Professional cleaning', 'A clean home on your terms',
                'From regular cleaning to help with specific rooms, let us know which tasks you want to prioritise and when you need them done.',
                'frontend/assets/images/cleaning.jpg', 'Explore cleaning services', '/services/cleaning', 'Care in the details'],
            ['comfortable-living', 'Our approach', 'Make your space feel like home',
                'We start by listening. Share what would make your home more comfortable, and we’ll discuss the options and next steps.',
                'frontend/assets/images/comfort.jpg', 'See how we work', '/our-approach', 'Comfort comes first'],
        ];

        foreach ($banners as $index => [$slug, $eyebrow, $title, $content, $image, $button, $url, $caption]) {
            SectionPost::withTrashed()->firstOrCreate(['kind' => 'banners', 'slug' => $slug], [
                'eyebrow' => $eyebrow, 'title' => $title, 'content' => $content, 'image' => $image,
                'image_alt' => $images[$image][1], 'button_label' => $button, 'button_url' => $url,
                'caption' => $caption, 'status' => 'published', 'sort_order' => $index + 1,
            ]);
        }
    }
}
