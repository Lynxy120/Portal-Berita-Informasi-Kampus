<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Kolom `user_id`, `category_id`, dan `music_track_id` sudah otomatis
     * terindeks lewat foreign key constraint, sehingga tidak perlu diulang.
     * Index di bawah ini menargetkan pola query nyata yang dipakai aplikasi:
     * listing published+urut tanggal, featured, sort by views, dan pencarian teks.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Menopang: where('status', 'published')->latest('published_at')
            $table->index(['status', 'published_at'], 'articles_status_published_at_index');

            // Menopang: where('status', ...)->where('is_featured', ...)
            $table->index(['status', 'is_featured'], 'articles_status_featured_index');

            // Menopang: orderBy('views', 'desc') di Dashboard "Popular Articles"
            $table->index('views', 'articles_views_index');
        });

        // MariaDB/MySQL FULLTEXT index agar pencarian judul & konten tidak lagi
        // menggunakan LIKE '%...%' (full table scan) melainkan MATCH ... AGAINST.
        if (config('database.default') !== 'sqlite') {
            DB::statement('ALTER TABLE articles ADD FULLTEXT articles_title_content_fulltext (title, content)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex('articles_status_published_at_index');
            $table->dropIndex('articles_status_featured_index');
            $table->dropIndex('articles_views_index');
        });

        if (config('database.default') !== 'sqlite') {
            DB::statement('ALTER TABLE articles DROP INDEX articles_title_content_fulltext');
        }
    }
};
