<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('poetries', function (Blueprint $table) {
            $table->string('layout_type', 40)->default('auto')->after('type')->index();
        });
    }

    public function down(): void
    {
        Schema::table('poetries', function (Blueprint $table) {
            $table->dropIndex(['layout_type']);
            $table->dropColumn('layout_type');
        });
    }
};
