<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('poet_books', function (Blueprint $table) {
            $table->string('default_layout_type', 40)
                ->default('auto')
                ->after('year')
                ->index();
        });
    }

    public function down(): void
    {
        Schema::table('poet_books', function (Blueprint $table) {
            $table->dropIndex(['default_layout_type']);
            $table->dropColumn('default_layout_type');
        });
    }
};
