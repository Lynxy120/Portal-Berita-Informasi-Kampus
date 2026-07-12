<?php

namespace App\Livewire\Admin;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\ArticleLike;
use App\Models\Category;
use App\Models\NewsletterSubscriber;
use Livewire\Component;

class Dashboard extends Component
{
    /**
     * Mengambil seluruh data statistik kompleks untuk Dashboard Admin
     */
    public function getStatsProperty(): array
    {
        return [
            'total_articles' => Article::count(),
            'published_articles' => Article::where('status', 'published')->count(),
            'total_views' => (int) Article::sum('views'),
            'total_likes' => (int) ArticleLike::count(),
            'total_subscribers' => NewsletterSubscriber::count(),
            'pending_comments' => ArticleComment::where('is_approved', 0)->count(),
        ];
    }

    /**
     * Mengambil daftar artikel dengan views tertinggi (Popular Articles)
     */
    public function getPopularArticlesProperty()
    {
        return Article::with(['category', 'user'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
    }

    /**
     * Mengambil aktivitas komentar terbaru di sistem
     */
    public function getRecentCommentsProperty()
    {
        return ArticleComment::with(['user', 'article'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    }

    /**
     * Mengambil distribusi jumlah artikel per kategori
     */
    public function getCategoryDistributionProperty()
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
        ])->layout('layouts.app');
    }
}
