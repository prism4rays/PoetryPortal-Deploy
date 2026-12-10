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
        Schema::create('poetries', function (Blueprint $table) {
            $table->id();

            /**
             * Relationships
             */

            $table->foreignId('poet_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('poetry_category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('book_id')
                ->nullable()
                ->constrained('poet_books')
                ->nullOnDelete();

            $table->foreignId('book_section_id')
                ->nullable()
                ->constrained('book_sections')
                ->nullOnDelete();

            /**
             * Titles
             */

            $table->string('title_urdu')->nullable()->index();
            $table->string('title_english')->nullable()->index();

            /**
             * Slug
             */

            $table->string('slug')->unique();

            /**
             * Poetry Content
             */

            $table->longText('content_urdu')->nullable();
            $table->longText('content_english')->nullable();

            /**
             * Roman Urdu
             */

            $table->longText('roman_urdu')->nullable();

            /**
             * Poetry Type
             */

            $table->enum('type', [
                'ghazal',
                'nazam',
                'sher',
                'rubai',
                'qata',
                'hamd',
                'naat',
                'marsiya',
                'other'
            ])->default('ghazal')->index();

            /**
             * Literary Metadata
             */

            $table->string('radeef')->nullable()->index();
            $table->string('qafia')->nullable()->index();
            $table->string('beher')->nullable();

            /**
             * Publishing Workflow
             */

            $table->enum('status', [
                'draft',
                'review',
                'published',
                'archived'
            ])->default('draft')->index();

            /**
             * Featured
             */

            $table->boolean('is_featured')->default(false);

            /**
             * Visibility
             */

            $table->boolean('is_published')->default(true);

            /**
             * Statistics
             */

            $table->unsignedBigInteger('views')->default(0);

            /**
             * Publishing
             */

            $table->timestamp('published_at')->nullable();

            /**
             * SEO
             */

            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            /**
             * Search Optimization
             */

            $table->text('search_index')->nullable();

            $table->timestamps();

            /**
             * Indexes
             */

            $table->index([
                'poet_id',
                'status',
                'is_featured',
                'is_published'
            ]);

            $table->index([
                'book_id',
                'book_section_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poetries');
    }
};