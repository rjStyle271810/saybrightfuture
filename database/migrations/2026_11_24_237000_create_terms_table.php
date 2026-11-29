<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('terms')) {
            Schema::create('terms', function (Blueprint $table) {
                $table->id();
                $table->string('name', 191);
                $table->string('slug', 191)->index();
                $table->string('taxonomy', 100)->default('category')->index();
                $table->text('description')->nullable();
                $table->unsignedBigInteger('parent_id')->nullable()->index();
                $table->integer('count')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // Seed default terms if empty
        if (DB::table('terms')->count() === 0) {
            $now = now();
            $defaultTerms = [
                // Blog Categories
                [
                    'name' => 'Accommodation Support',
                    'slug' => 'accommodation-support',
                    'taxonomy' => 'blog_category',
                    'description' => 'Guidance and support solutions for assisted and independent living accommodations.',
                    'count' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Home Cleaning',
                    'slug' => 'home-cleaning',
                    'taxonomy' => 'blog_category',
                    'description' => 'Professional domestic and specialized sanitization services for tidy living spaces.',
                    'count' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Independent Living',
                    'slug' => 'independent-living',
                    'taxonomy' => 'blog_category',
                    'description' => 'Skill-building, home routines, and independence empowerment for participants.',
                    'count' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Service Guides',
                    'slug' => 'service-guides',
                    'taxonomy' => 'blog_category',
                    'description' => 'Clear practical resources, planning advice, and helpful care directories.',
                    'count' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],

                // Service Categories
                [
                    'name' => 'Accommodation',
                    'slug' => 'accommodation',
                    'taxonomy' => 'service_category',
                    'description' => 'Assisted and specialized living arrangements, respite, and SIL services.',
                    'count' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Cleaning',
                    'slug' => 'cleaning',
                    'taxonomy' => 'service_category',
                    'description' => 'Domestic cleaning, sanitization, and living area hygiene management.',
                    'count' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'General Support',
                    'slug' => 'general-support',
                    'taxonomy' => 'service_category',
                    'description' => 'Core day-to-day personal support, community access, and care coordination.',
                    'count' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],

                // FAQ Categories
                [
                    'name' => 'General',
                    'slug' => 'general',
                    'taxonomy' => 'faq_category',
                    'description' => 'General inquiries regarding intake, care models, and pricing.',
                    'count' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Accommodation',
                    'slug' => 'faq-accommodation',
                    'taxonomy' => 'faq_category',
                    'description' => 'Common questions regarding accommodation support and eligibility.',
                    'count' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Cleaning',
                    'slug' => 'faq-cleaning',
                    'taxonomy' => 'faq_category',
                    'description' => 'Questions on domestic cleaning scheduling, supplies, and scope.',
                    'count' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],

                // Blog Tags
                [
                    'name' => 'NDIS',
                    'slug' => 'ndis',
                    'taxonomy' => 'blog_tag',
                    'description' => 'National Disability Insurance Scheme guidelines, plans, and funding.',
                    'count' => 3,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Disability Support',
                    'slug' => 'disability-support',
                    'taxonomy' => 'blog_tag',
                    'description' => 'Dedicated participant assistance, care plans, and community accessibility.',
                    'count' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Wellbeing',
                    'slug' => 'wellbeing',
                    'taxonomy' => 'blog_tag',
                    'description' => 'Physical, mental, and social wellness strategies.',
                    'count' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Care Guide',
                    'slug' => 'care-guide',
                    'taxonomy' => 'blog_tag',
                    'description' => 'Practical advice and tips for families, carers, and individuals.',
                    'count' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Independent Living',
                    'slug' => 'tag-independent-living',
                    'taxonomy' => 'blog_tag',
                    'description' => 'Tips, skill-building, and routines for independent life.',
                    'count' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ];

            DB::table('terms')->insert($defaultTerms);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terms');
    }
};
