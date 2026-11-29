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
        Schema::table('pages', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('acf_field_groups', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('acf_field_groups', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
