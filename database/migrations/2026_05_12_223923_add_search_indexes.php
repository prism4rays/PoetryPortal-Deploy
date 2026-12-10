<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run migrations.
     */
    public function up(): void
    {
        // FULLTEXT indexes are supported by MySQL, not SQLite.
        // Skip index creation when running the SQLite test database.
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        Schema::table('poetries', function (Blueprint $table) {
            $table->fullText([
                'title_urdu',
                'title_english',
                'search_index',
            ], 'poetry_search_fulltext');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->fullText([
                'title_urdu',
                'title_english',
                'search_index',
            ], 'article_search_fulltext');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->fullText([
                'title_urdu',
                'title_english',
                'search_index',
            ], 'page_search_fulltext');
        });
    }

    /**
     * Reverse migrations.
     */
    public function down(): void
    {
        // These indexes are only created on MySQL.
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        Schema::table('poetries', function (Blueprint $table) {
            $table->dropFullText('poetry_search_fulltext');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropFullText('article_search_fulltext');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropFullText('page_search_fulltext');
        });
    }
};