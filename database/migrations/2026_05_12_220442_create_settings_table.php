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
        Schema::create('settings', function (Blueprint $table) {

            $table->id();

            /**
             * Grouping
             */

            $table->string('group')
                ->index();

            /**
             * Key
             */

            $table->string('key')
                ->index();

            /**
             * Value
             */

            $table->longText('value')
                ->nullable();

            /**
             * Type
             */

            $table->enum('type', [
                'text',
                'textarea',
                'number',
                'boolean',
                'json',
                'image',
                'color'
            ])->default('text');

            /**
             * UI Label
             */

            $table->string('label')
                ->nullable();

            /**
             * Help Text
             */

            $table->text('description')
                ->nullable();

            /**
             * Visibility
             */

            $table->boolean('is_public')
                ->default(false);

            $table->timestamps();

            /**
             * Prevent duplicate keys inside group
             */

            $table->unique([
                'group',
                'key'
            ], 'setting_group_key_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};