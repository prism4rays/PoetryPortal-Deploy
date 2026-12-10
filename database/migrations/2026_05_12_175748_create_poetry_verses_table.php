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
        Schema::create('poetry_verses', function (Blueprint $table) {
            $table->id();

            /**
             * Relationship
             */

            $table->foreignId('poetry_id')
                ->constrained()
                ->cascadeOnDelete();

            /**
             * Verse Content
             */

            $table->text('misra_1');

            $table->text('misra_2')
                ->nullable();

            /**
             * Optional Translation
             */

            $table->text('translation')
                ->nullable();

            /**
             * Optional Roman Urdu
             */

            $table->text('roman_urdu')
                ->nullable();

            /**
             * Verse Explanation
             */

            $table->text('explanation')
                ->nullable();

            /**
             * Sorting
             */

            $table->unsignedInteger('sort_order')
                ->default(0);

            /**
             * Verse Type
             */

            $table->enum('verse_type', [
                'sher',
                'misra',
                'stanza',
                'rubai',
                'other'
            ])->default('sher');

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
                'poetry_id',
                'sort_order'
            ]);

            $table->index([
                'verse_type',
                'is_published'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poetry_verses');
    }
};