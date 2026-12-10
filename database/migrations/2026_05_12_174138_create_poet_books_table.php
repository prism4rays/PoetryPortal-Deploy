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
        Schema::create('poet_books', function (Blueprint $table) {
            $table->id();

            // Relationship
            $table->foreignId('poet_id')
                ->constrained()
                ->cascadeOnDelete();

            // Titles
            $table->string('title_urdu')->index();
            $table->string('title_english')->nullable()->index();

            // Slug
            $table->string('slug')->unique();

            // Description
            $table->longText('description_urdu')->nullable();
            $table->longText('description_english')->nullable();

            // Metadata
            $table->string('year')->nullable();

            // Cover Image
            $table->string('cover_image')->nullable();

            // Status
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            // Views
            $table->unsignedBigInteger('views')->default(0);

            $table->timestamps();

            // Indexes
            $table->index(['poet_id', 'is_published']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poet_books');
    }
};