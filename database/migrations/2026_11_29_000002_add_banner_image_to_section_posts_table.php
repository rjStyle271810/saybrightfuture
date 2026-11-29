<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('section_posts', function (Blueprint $table) {
            if (!Schema::hasColumn('section_posts', 'banner_image')) {
                $table->string('banner_image', 255)->nullable()->after('image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('section_posts', function (Blueprint $table) {
            if (Schema::hasColumn('section_posts', 'banner_image')) {
                $table->dropColumn('banner_image');
            }
        });
    }
};
