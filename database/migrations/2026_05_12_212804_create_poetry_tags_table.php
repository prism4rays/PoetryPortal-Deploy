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
        Schema::create('poetry_tags', function (Blueprint $table) {
            $table->id();

            /**
             * Tag Names
             */

            $table->string('name')->unique()->index();

            /**
             * Slug
             */

            $table->string('slug')->unique();

            /**
             * Optional Description
             */

            $table->text('description')->nullable();

            /**
             * SEO
             */

            $table->string('meta_title')->nullable();

            $table->text('meta_description')->nullable();

            /**
             * Featured
             */

            $table->boolean('is_featured')
                ->default(false);

            /**
             * Status
             */

            $table->boolean('is_published')
                ->default(true);

            $table->timestamps();

            /**
             * Indexes
             */

            $table->index([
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
        Schema::dropIfExists('poetry_tags');
    }
};