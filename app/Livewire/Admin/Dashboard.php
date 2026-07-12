<?php

namespace App\Livewire\Admin;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\ArticleLike;
use App\Models\Category;
use App\Models\NewsletterSubscriber;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    public function getStatsProperty(): array
    {
        return [
            'total_articles' => Article::count(),
            'published_articles' => Article::published()->count(),
            'total_views' => (int) Article::sum('views'),
            'total_likes' => (int) ArticleLike::count(),
            'total_subscribers' => NewsletterSubscriber::count(),
            'pending_comments' => ArticleComment::where('is_approved', 0)->count(),
            'total_editors' => User::where('role', 'editor')->count(),
            'active_editors' => User::where('role', 'editor')->whereHas('articles', fn ($q) => $q->published())->count(),
            'total_tags' => Tag::count(),
            'total_categories' => Category::count(),
        ];
    }

    /**
     * Top 3 trending articles from the past 7 days using weighted score:
     * score = (views_in_7d * 0.4) + (likes_in_7d * 0.6)
     */
    public function getTrendingArticlesProperty(): Collection
    {
        $weekAgo = Carbon::now()->subDays(7);

        $articles = Article::query()
            ->select('articles.id', 'articles.title', 'articles.slug', 'articles.category_id', 'articles.user_id', 'articles.views')
            ->with(['category:id,name', 'user:id,name'])
            ->where('status', 'published')
            ->where('published_at', '>=', $weekAgo)
            ->get()
            ->map(function ($article) use ($weekAgo) {
                $recentViews = $article->views;
                $recentLikes = $article->likes()
                    ->where('created_at', '>=', $weekAgo)
                    ->count();

                $article->trending_score = ($recentViews * 0.4) + ($recentLikes * 0.6);
                $article->recent_likes = $recentLikes;

                return $article;
            })
            ->sortByDesc('trending_score')
            ->take(3)
            ->values();

        return $articles;
    }

    /**
     * Daily views aggregated for the past 7 days, used for the SVG line chart.
     *
     * @return array{labels: array<int, string>, values: array<int, int>, max: int}
     */
    public function getDailyViewsProperty(): array
    {
        $days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days->push([
                'label' => $date->format('d M'),
                'count' => 0,
            ]);
        }

        $viewsPerDay = Article::query()
            ->selectRaw('DATE(created_at) as day, SUM(views) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get()
            ->pluck('total', 'day');

        foreach ($days as &$day) {
            $dayKey = Carbon::parse($day['label'].' '.now()->year)->format('Y-m-d');
            if ($viewsPerDay->has($dayKey)) {
                $day['count'] = (int) $viewsPerDay[$dayKey];
            }
        }

        $labels = array_column($days->toArray(), 'label');
        $values = array_column($days->toArray(), 'count');
        $max = max(array_merge($values, [1]));

        return [
            'labels' => $labels,
            'values' => $values,
            'max' => $max,
        ];
    }

    /**
     * Mengambil daftar artikel dengan views tertinggi (Popular Articles)
     */
    public function getPopularArticlesProperty(): Collection
    {
        return Article::with(['category', 'user'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
    }

    /**
     * Mengambil aktivitas komentar terbaru di sistem
     */
    public function getRecentCommentsProperty(): Collection
    {
        return ArticleComment::with(['user', 'article'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    }

    /**
     * Mengambil distribusi jumlah artikel per kategori
     */
    public function getCategoryDistributionProperty(): Collection
    {
        return Category::withCount('articles')
            ->orderBy('articles_count', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'stats' => $this->stats,
            'popularArticles' => $this->popularArticles,
            'recentComments' => $this->recentComments,
            'categories' => $this->categoryDistribution,
            'trendingArticles' => $this->trendingArticles,
            'dailyViews' => $this->dailyViews,
        ])->layout('layouts.app');
    }
}
