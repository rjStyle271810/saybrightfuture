<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Menus table
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug', 191)->unique();
            $table->string('location')->nullable(); // header, footer_quick, footer_services
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Menu Items table (Supports hierarchical nesting / submenus)
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->string('title');
            $table->string('url')->nullable();
            $table->string('target')->default('_self'); // _self, _blank
            $table->string('type')->default('custom'); // page, service, custom
            $table->string('model_type')->nullable(); // Page, Service
            $table->unsignedBigInteger('model_id')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. User Profile enhancement fields
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('display_name')->nullable()->after('last_name');
            $table->string('job_title')->nullable()->after('display_name');
            $table->string('website')->nullable()->after('phone');
            $table->string('country')->nullable()->after('website');
            $table->text('address')->nullable()->after('country');
            $table->string('theme_preference')->default('default')->after('avatar'); // solid, gradient, etc.
        });

        // 4. Media table enhancement
        Schema::table('media', function (Blueprint $table) {
            $table->string('title')->nullable()->after('original_name');
            $table->string('dimensions')->nullable()->after('size');
            $table->string('disk')->default('public')->after('path');
            $table->softDeletes()->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn(['title', 'dimensions', 'disk', 'deleted_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'display_name',
                'job_title',
                'website',
                'country',
                'address',
                'theme_preference',
            ]);
        });

        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
    }
};
