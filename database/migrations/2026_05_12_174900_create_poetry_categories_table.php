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
        Schema::create('poetry_categories', function (Blueprint $table) {
            $table->id();

            // Titles
            $table->string('title_urdu')->index();
            $table->string('title_english')->nullable()->index();

            // Slug
            $table->string('slug')->unique();

            // Description
            $table->text('description_urdu')->nullable();
            $table->text('description_english')->nullable();

            // UI
            $table->string('icon')->nullable();

            // Status
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            // Sorting
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            // Indexes
            $table->index([
                'is_featured',
                'is_published',
                'sort_order'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poetry_categories');
    }
};