<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Query paling sering dijalankan: mengambil komentar approved milik satu
     * artikel (API publik), dan filter antrean is_approved di panel admin.
     */
    public function up(): void
    {
        Schema::table('article_comments', function (Blueprint $table) {
            $table->index(['article_id', 'is_approved', 'created_at'], 'comments_article_approved_created_index');
            $table->index('is_approved', 'comments_is_approved_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('article_comments', function (Blueprint $table) {
            $table->dropIndex('comments_article_approved_created_index');
            $table->dropIndex('comments_is_approved_index');
        });
    }
};
