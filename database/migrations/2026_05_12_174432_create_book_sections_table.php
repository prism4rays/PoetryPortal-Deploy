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
        Schema::create('book_sections', function (Blueprint $table) {
            $table->id();

            // Relationship
            $table->foreignId('poet_book_id')
                ->constrained()
                ->cascadeOnDelete();

            // Titles
            $table->string('title_urdu')->index();
            $table->string('title_english')->nullable()->index();

            // Slug
            $table->string('slug')->unique();

            // Description
            $table->text('description_urdu')->nullable();
            $table->text('description_english')->nullable();

            // Sorting
            $table->unsignedInteger('sort_order')->default(0);

            // Status
            $table->boolean('is_published')->default(true);

            $table->timestamps();

            // Indexes
            $table->index([
                'poet_book_id',
                'sort_order',
                'is_published'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_sections');
    }
};