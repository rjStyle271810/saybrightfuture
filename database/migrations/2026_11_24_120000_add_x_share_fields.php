<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['pages', 'services'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('twitter_title')->nullable();
                $table->text('twitter_description')->nullable();
                $table->string('twitter_image')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['pages', 'services'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn(['twitter_title', 'twitter_description', 'twitter_image']);
            });
        }
    }
};
