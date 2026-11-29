<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blog_categories')) {
            Schema::create('blog_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 191);
                $table->string('slug', 191)->unique();
                $table->text('description')->nullable();
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->string('banner_image', 255)->nullable();
                $table->string('thumbnail_image', 255)->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blog_tags')) {
            Schema::create('blog_tags', function (Blueprint $table) {
                $table->id();
                $table->string('name', 191);
                $table->string('slug', 191)->unique();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // Populate initial categories from config
        $initialCategories = [
            'accommodation-support' => [
                'name' => 'Accommodation Support',
                'description' => 'Guidance and support solutions for assisted and independent living accommodations.',
                'banner_image' => '/frontend/assets/images/hero.jpg',
                'thumbnail_image' => '/frontend/assets/images/hero.jpg',
            ],
            'home-cleaning' => [
                'name' => 'Home Cleaning',
                'description' => 'Professional domestic and specialized sanitization services for tidy living spaces.',
                'banner_image' => '/frontend/assets/images/about.jpg',
                'thumbnail_image' => '/frontend/assets/images/about.jpg',
            ],
            'independent-living' => [
                'name' => 'Independent Living',
                'description' => 'Skill-building, home routines, and independence empowerment for participants.',
                'banner_image' => '/frontend/assets/images/home.jpg',
                'thumbnail_image' => '/frontend/assets/images/home.jpg',
            ],
            'service-guides' => [
                'name' => 'Service Guides',
                'description' => 'Clear practical resources, planning advice, and helpful care directories.',
                'banner_image' => '/frontend/assets/images/hero.jpg',
                'thumbnail_image' => '/frontend/assets/images/hero.jpg',
            ],
        ];

        foreach ($initialCategories as $slug => $data) {
            DB::table('blog_categories')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'banner_image' => $data['banner_image'],
                    'thumbnail_image' => $data['thumbnail_image'],
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // Populate initial tags from existing blog posts
        if (Schema::hasTable('section_posts')) {
            $existingTags = DB::table('section_posts')
                ->where('kind', 'blog')
                ->whereNotNull('tags')
                ->pluck('tags');

            $allTags = [];
            foreach ($existingTags as $tagJson) {
                $decoded = is_string($tagJson) ? json_decode($tagJson, true) : $tagJson;
                if (is_array($decoded)) {
                    foreach ($decoded as $t) {
                        $clean = trim((string) $t);
                        if ($clean !== '') {
                            $allTags[Str::slug($clean)] = Str::headline($clean);
                        }
                    }
                }
            }

            foreach ($allTags as $slug => $name) {
                DB::table('blog_tags')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'name' => $name,
                        'description' => 'Articles and resources tagged with ' . $name . '.',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_tags');
        Schema::dropIfExists('blog_categories');
    }
};
