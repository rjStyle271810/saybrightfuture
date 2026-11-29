<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('section_posts', function (Blueprint $table) {
            $table->string('slug')->nullable();
            $table->unique(['kind', 'slug']);
            $table->text('excerpt')->nullable();
            $table->json('categories')->nullable();
            $table->json('tags')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('mobile_image')->nullable();
            $table->string('caption')->nullable();
            $table->string('secondary_label')->nullable();
            $table->string('secondary_url')->nullable();
        });
        foreach (['pages', 'services'] as $table) {
            Schema::table($table, fn (Blueprint $table) => $table->string('original_slug')->nullable()->index());
        }
    }

    public function down(): void
    {
        Schema::table('section_posts', function (Blueprint $table) {
            $table->dropUnique(['kind', 'slug']);
            $table->dropColumn(['slug', 'excerpt', 'categories', 'tags', 'image_alt', 'mobile_image', 'caption', 'secondary_label', 'secondary_url']);
        });
        foreach (['pages', 'services'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropIndex(['original_slug']);
                $table->dropColumn('original_slug');
            });
        }
    }
};
