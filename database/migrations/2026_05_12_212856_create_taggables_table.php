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
        Schema::create('taggables', function (Blueprint $table) {

            $table->id();

            /**
             * Tag Relationship
             */

            $table->foreignId('poetry_tag_id')
                ->constrained()
                ->cascadeOnDelete();

            /**
             * Polymorphic Relation
             */

            $table->morphs('taggable');

            $table->timestamps();

            /**
             * Prevent duplicate tags
             */

            $table->unique([
                'poetry_tag_id',
                'taggable_id',
                'taggable_type'
            ], 'taggable_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taggables');
    }
};