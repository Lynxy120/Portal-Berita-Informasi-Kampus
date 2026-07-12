<?php

namespace App\Services;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    private const CACHE_TTL_SECONDS = 60;

    /**
     * Statistik dashboard di-cache 60 detik: data ini dibaca setiap kali admin
     * membuka dashboard tapi jarang berubah signifikan detik-ke-detik, jadi
     * cache pendek sudah cukup untuk menghindari 4 query agregat berulang.
     *
     * @return array{total_articles: int, published_articles: int, total_views: int, pending_comments: int}
     */
    public function stats(): array
    {
        return Cache::remember('dashboard.stats', self::CACHE_TTL_SECONDS, fn () => [
            'total_articles' => Article::count(),
            'published_articles' => Article::published()->count(),
            'total_views' => (int) Article::sum('views'),
            'pending_comments' => ArticleComment::pending()->count(),
        ]);
    }

    public function popularArticles(int $limit = 5): Collection
    {
        return Cache::remember("dashboard.popular_articles.{$limit}", self::CACHE_TTL_SECONDS, function () use ($limit) {
            return Article::query()
                ->select(['id', 'title', 'slug', 'views', 'category_id', 'user_id'])
                ->with(['category:id,name', 'user:id,name'])
                ->orderByDesc('views')
                ->take($limit)
                ->get();
        });
    }

    public function recentComments(int $limit = 5): Collection
    {
        return Cache::remember("dashboard.recent_comments.{$limit}", self::CACHE_TTL_SECONDS, function () use ($limit) {
            return ArticleComment::query()
                ->with(['user:id,name', 'article:id,title,slug'])
                ->latest()
                ->take($limit)
                ->get();
        });
    }

    public function categoryDistribution(): Collection
    {
        return Cache::remember('dashboard.category_distribution', self::CACHE_TTL_SECONDS, function () {
            return Category::withCount('articles')->orderByDesc('articles_count')->get();
        });
    }

    public static function forget(): void
    {
        Cache::forget('dashboard.stats');
        Cache::forget('dashboard.popular_articles.5');
        Cache::forget('dashboard.recent_comments.5');
        Cache::forget('dashboard.category_distribution');
    }
}
