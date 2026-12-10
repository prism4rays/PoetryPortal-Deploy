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
			Schema::table('poetries', function (Blueprint $table) {

				$table->foreignId('poet_book_id')
					->nullable()
					->after('poet_id')
					->constrained('poet_books')
					->nullOnDelete();
			});
		}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('poetries', function (Blueprint $table) {
            //
        });
    }
};
