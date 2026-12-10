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
        Schema::create('comments', function (Blueprint $table) {

            $table->id();

            /**
             * User
             */

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /**
             * Polymorphic Commentable
             */

            $table->morphs('commentable');

            /**
             * Nested Replies
             */

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('comments')
                ->cascadeOnDelete();

            /**
             * Comment Body
             */

            $table->text('comment');

            /**
             * Moderation
             */

            $table->boolean('is_approved')
                ->default(false);

            $table->boolean('is_spam')
                ->default(false);

            /**
             * IP Tracking
             */

            $table->string('ip_address')
                ->nullable();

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
                'is_approved',
                'is_spam',
                'is_published'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};