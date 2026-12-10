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
        Schema::create('seo_meta', function (Blueprint $table) {

            $table->id();

            /**
             * Polymorphic SEO Owner
             */

            $table->morphs('seoable');

            /**
             * SEO Basics
             */

            $table->string('meta_title')
                ->nullable();

            $table->text('meta_description')
                ->nullable();

            $table->text('keywords')
                ->nullable();

            /**
             * OpenGraph
             */

            $table->string('og_title')
                ->nullable();

            $table->text('og_description')
                ->nullable();

            $table->string('og_image')
                ->nullable();

            /**
             * Twitter Card
             */

            $table->string('twitter_title')
                ->nullable();

            $table->text('twitter_description')
                ->nullable();

            $table->string('twitter_image')
                ->nullable();

            /**
             * Structured Data
             */

            $table->json('structured_data')
                ->nullable();

            /**
             * Canonical URL
             */

            $table->string('canonical_url')
                ->nullable();

            /**
             * Robots
             */

            $table->string('robots')
                ->default('index,follow');

            $table->timestamps();

            /**
             * Prevent duplicates
             */

            $table->unique([
                'seoable_id',
                'seoable_type'
            ], 'seoable_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_meta');
    }
};