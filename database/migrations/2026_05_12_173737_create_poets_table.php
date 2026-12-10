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
        Schema::create('poets', function (Blueprint $table) {
            $table->id();

            // Names
            $table->string('name_urdu')->index();
            $table->string('name_english')->nullable()->index();

            // Slug
            $table->string('slug')->unique();

            // Biography
            $table->longText('bio_urdu')->nullable();
            $table->longText('bio_english')->nullable();

            // Metadata
            $table->string('birth_year')->nullable();
            $table->string('death_year')->nullable();

            // Location
            $table->string('city')->nullable();
            $table->string('country')->nullable();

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
            $table->index(['is_featured', 'is_published']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poets');
    }
};