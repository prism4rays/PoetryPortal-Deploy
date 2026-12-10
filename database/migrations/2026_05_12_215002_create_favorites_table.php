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
        Schema::create('favorites', function (Blueprint $table) {

            $table->id();

            /**
             * User
             */

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            /**
             * Polymorphic Favoritable
             */

            $table->morphs('favoritable');

            $table->timestamps();

            /**
             * Prevent duplicate favorites
             */

            $table->unique([
                'user_id',
                'favoritable_id',
                'favoritable_type'
            ], 'favorite_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};