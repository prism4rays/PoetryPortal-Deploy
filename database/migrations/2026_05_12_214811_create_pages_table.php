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
        Schema::create('pages', function (Blueprint $table) {

            $table->id();

            /**
             * Titles
             */

            $table->string('title_urdu')
                ->index();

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

            $table->longText('content_urdu')
                ->nullable();

            $table->longText('content_english')
                ->nullable();

            /**
             * Page Type
             */

            $table->enum('type', [
                'static',
                'landing',
                'education',
                'policy',
                'custom'
            ])->default('static')->index();

            /**
             * Status Workflow
             */

            $table->enum('status', [
                'draft',
                'review',
                'published',
                'archived'
            ])->default('draft')->index();

            /**
             * Visibility
             */

            $table->boolean('is_featured')
                ->default(false);

            $table->boolean('is_published')
                ->default(true);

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

            /**
             * Publishing
             */

            $table->timestamp('published_at')
                ->nullable();

            /**
             * Views
             */

            $table->unsignedBigInteger('views')
                ->default(0);

            /**
             * Sorting
             */

            $table->unsignedInteger('sort_order')
                ->default(0);

            $table->timestamps();

            /**
             * Indexes
             */

            $table->index([
                'status',
                'is_featured',
                'is_published'
            ]);

            $table->index([
                'type',
                'sort_order'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};