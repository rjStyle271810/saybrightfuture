<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['pages', 'services', 'faqs'] as $table) {
            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                $blueprint->unsignedBigInteger('author_id')->nullable();
                if ($table !== 'pages') {
                    $blueprint->json('categories')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['pages', 'services', 'faqs'] as $table) {
            Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropColumn(
                $table === 'pages' ? ['author_id'] : ['author_id', 'categories']
            ));
        }
    }
};
