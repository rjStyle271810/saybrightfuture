<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('section_posts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('kind', 20);
            $table->string('title');
            $table->string('eyebrow')->nullable();
            $table->text('content')->nullable();
            $table->string('image')->nullable();
            $table->string('button_label')->nullable();
            $table->string('button_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 20)->default('draft');
            $table->unsignedBigInteger('author_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status', 'sort_order']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->string('banner_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pages', fn (Blueprint $table) => $table->dropColumn('banner_image'));
        Schema::dropIfExists('section_posts');
    }
};
