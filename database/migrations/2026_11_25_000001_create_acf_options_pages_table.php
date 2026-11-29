<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acf_options_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug', 191)->unique();
            $table->string('menu_title')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed default Global Options Page
        DB::table('acf_options_pages')->insert([
            [
                'title' => 'Global Options',
                'slug' => 'global_options',
                'menu_title' => 'Global Options',
                'description' => 'Site-wide theme settings, branding, contact details, and global content.',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Theme General Settings',
                'slug' => 'theme_general_settings',
                'menu_title' => 'Theme Settings',
                'description' => 'Header, footer, and general theme appearance options.',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('acf_options_pages');
    }
};
