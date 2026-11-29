<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['services', 'faqs', 'section_posts'] as $tableName) {
            if (!Schema::hasColumn($tableName, 'is_trending')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->boolean('is_trending')->default(false)->after('status')->index();
                });
            }
        }

        // Preserve current homepage visibility for existing published services & top 5 FAQs
        DB::table('services')->where('status', 'published')->update(['is_trending' => true]);
        $topFaqIds = DB::table('faqs')->where('status', 'published')->orderBy('sort_order')->limit(5)->pluck('id');
        if ($topFaqIds->isNotEmpty()) {
            DB::table('faqs')->whereIn('id', $topFaqIds)->update(['is_trending' => true]);
        }
    }

    public function down(): void
    {
        foreach (['services', 'faqs', 'section_posts'] as $tableName) {
            if (Schema::hasColumn($tableName, 'is_trending')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('is_trending');
                });
            }
        }
    }
};
