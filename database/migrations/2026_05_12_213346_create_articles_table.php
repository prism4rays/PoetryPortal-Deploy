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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();

            /**
             * Author
             */

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /**
             * Optional Poet Link
             */

            $table->foreignId('poet_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /**
             * Titles
             */

            $table->string('title_urdu')->index();

            $table->string('title_english')
                ->nullable()
                ->index();

            /**
             * Slug
             */

            $table->string('slug')
                ->unique();

            /**
             * Content
             */

            $table->longText('content_urdu');

            $table->longText('content_english')
                ->nullable();

            /**
             * Excerpt
             */

            $table->text('excerpt')
                ->nullable();

            /**
             * Featured Image
             */

            $table->string('featured_image')
                ->nullable();

            /**
             * Article Type
             */

            $table->enum('type', [
                'biography',
                'analysis',
                'education',
                'history',
                'feature',
                'news',
                'other'
            ])->default('feature')->index();

            /**
             * Workflow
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

            $table->boolean('is_featured')
                ->default(false);

            /**
             * Visibility
             */

            $table->boolean('is_published')
                ->default(true);

            /**
             * Statistics
             */

            $table->unsignedBigInteger('views')
                ->default(0);

            /**
             * Publishing
             */

            $table->timestamp('published_at')
                ->nullable();

            /**
             * SEO
             */

            $table->string('meta_title')
                ->nullable();

            $table->text('meta_description')
                ->nullable();

            /**
             * Search
             */

            $table->text('search_index')
                ->nullable();

            $table->timestamps();

            /**
             * Indexes
             */

            $table->index([
                'status',
                'is_featured',
                'is_published'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};