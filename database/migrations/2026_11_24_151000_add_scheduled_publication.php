<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['pages', 'services', 'faqs', 'section_posts'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dateTime('published_at')->nullable()->index());
        }
    }

    public function down(): void
    {
        foreach (['pages', 'services', 'faqs', 'section_posts'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['published_at']);
                $table->dropColumn('published_at');
            });
        }
    }
};
