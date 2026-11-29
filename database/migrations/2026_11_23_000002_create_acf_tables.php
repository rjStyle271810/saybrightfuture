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
        // 1. ACF Field Groups table
        Schema::create('acf_field_groups', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('key', 191)->unique();
            $table->text('description')->nullable();
            $table->json('location_rules')->nullable(); // e.g. [[{"param":"page","operator":"==","value":"home"}]]
            $table->string('position')->default('normal'); // normal, side, acf_after_title
            $table->string('style')->default('default'); // default, seamless
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 2. ACF Fields table
        Schema::create('acf_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_group_id')->constrained('acf_field_groups')->onDelete('cascade');
            $table->unsignedBigInteger('parent_id')->nullable(); // For repeater subfields
            $table->string('label');
            $table->string('name', 191);
            $table->string('key', 191)->unique();
            $table->string('type')->default('text'); // text, textarea, wysiwyg, number, email, image, select, boolean, repeater
            $table->text('instructions')->nullable();
            $table->boolean('required')->default(false);
            $table->text('default_value')->nullable();
            $table->json('options')->nullable(); // Choices for select, min/max, subfields for repeater, etc.
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['field_group_id', 'sort_order']);
            $table->index('parent_id');
        });

        // 3. ACF Field Values table
        Schema::create('acf_field_values', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type', 100); // App\Models\Page, App\Models\Service, etc.
            $table->unsignedBigInteger('entity_id');
            $table->string('field_name', 100);
            $table->foreignId('field_id')->nullable()->constrained('acf_fields')->nullOnDelete();
            $table->longText('value')->nullable(); // String or JSON (for repeaters, arrays)
            $table->timestamps();

            $table->unique(['entity_type', 'entity_id', 'field_name'], 'acf_entity_field_unique');
            $table->index(['entity_type', 'entity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acf_field_values');
        Schema::dropIfExists('acf_fields');
        Schema::dropIfExists('acf_field_groups');
    }
};
