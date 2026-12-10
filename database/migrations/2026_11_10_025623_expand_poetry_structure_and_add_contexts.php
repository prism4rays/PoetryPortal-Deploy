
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
        /*
        |--------------------------------------------------------------------------
        | 1. Extend the poetries table
        |--------------------------------------------------------------------------
        */

        Schema::table('poetries', function (Blueprint $table) {
            $table->text('poem_sub_title')
            ->nullable()
            ->after('title_english');

                $table->enum('verification_status', [
                'unverified',
                'in_review',
                'verified',
                'needs_correction',
            ])->default('unverified')
              ->index()
              ->after('status');
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Create poetry_stanzas table
        |--------------------------------------------------------------------------
        */

        Schema::create('poetry_stanzas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('poetry_id')
                ->constrained('poetries')
                ->cascadeOnDelete();

            $table->string('stanza_heading')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->enum('verification_status', [
                'unverified',
                'in_review',
                'verified',
                'needs_correction',
            ])->default('unverified');

            $table->timestamps();

            $table->index([
                'poetry_id',
                'sort_order',
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Extend poetry_verses table
        |--------------------------------------------------------------------------
        */

        Schema::table('poetry_verses', function (Blueprint $table) {
            $table->foreignId('stanza_id')
                ->nullable()
                ->after('poetry_id')
                ->constrained('poetry_stanzas')
                ->nullOnDelete();

            $table->enum('verification_status', [
                'unverified',
                'in_review',
                'verified',
                'needs_correction',
            ])->default('unverified')
              ->after('is_published');

            $table->index([
                'stanza_id',
                'sort_order',
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Create poetry_contexts table
        |--------------------------------------------------------------------------
        */

        Schema::create('poetry_contexts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('poetry_id')
                ->constrained('poetries')
                ->cascadeOnDelete();

            $table->enum('context_type', [
                'reference_header',
                'footer',
            ]);

            $table->longText('content_urdu')->nullable();

            $table->longText('content_english')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->enum('verification_status', [
                'unverified',
                'in_review',
                'verified',
                'needs_correction',
            ])->default('unverified');

            $table->timestamps();

            $table->index([
                'poetry_id',
                'context_type',
                'sort_order',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove context records table.
        Schema::dropIfExists('poetry_contexts');

        // Remove verse-to-stanza relationship and new fields.
        Schema::table('poetry_verses', function (Blueprint $table) {
            $table->dropForeign(['stanza_id']);
            $table->dropIndex(['stanza_id', 'sort_order']);
            $table->dropColumn([
                'stanza_id',
                'verification_status',
            ]);
        });

        // Remove stanza table.
        Schema::dropIfExists('poetry_stanzas');

        // Remove new poem fields.
        Schema::table('poetries', function (Blueprint $table) {
            $table->dropIndex(['verification_status']);
            $table->dropColumn([
                'poem_sub_title',
                'verification_status',
            ]);
        });
    }
};
