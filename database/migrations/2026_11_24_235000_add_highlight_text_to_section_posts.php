<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('section_posts') && !Schema::hasColumn('section_posts', 'highlight_text')) {
            Schema::table('section_posts', function (Blueprint $table) {
                $table->string('highlight_text', 191)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('section_posts', function (Blueprint $table) {
            $table->dropColumn('highlight_text');
        });
    }
};
