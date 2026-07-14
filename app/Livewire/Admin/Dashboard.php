<?php

namespace App\Livewire\Admin;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\ArticleLike;
use App\Models\Category;
use App\Models\NewsletterSubscriber;
use App\Models\PageView;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;

class Dashboard extends Component
{
    public array $stats = [];

    public ?Collection $trendingArticles = null;

    public array $dailyViews = ['labels' => [], 'values' => [], 'max' => 1];

    public array $chartLabels = [];

    public array $chartValues = [];

    public ?Collection $popularArticles = null;

    public ?Collection $recentComments = null;

    public ?Collection $categoryDistribution = null;

    public string $liveUpdateTimestamp = '';

    public function mount(): void
    {
        $this->loadDashboardMetrics();
        $this->syncChartData();
    }

    /**
     * Recalculate every metric on EVERY render so that wire:poll.30s
     * always delivers fresh data to the browser without a full reload.
     */
    public function render()
    {
        $this->loadDashboardMetrics();
        $this->syncChartData();

        return view('livewire.admin.dashboard', [
            'stats' => $this->stats,
            'popularArticles' => $this->popularArticles,
            'recentComments' => $this->recentComments,
            'categories' => $this->categoryDistribution,
            'trendingArticles' => $this->trendingArticles,
            'dailyViews' => $this->dailyViews,
            'chartLabels' => $this->chartLabels,
            'chartValues' => $this->chartValues,
            'liveUpdateTimestamp' => $this->liveUpdateTimestamp,
        ])->layout('layouts.app');
    }

    /**
     * Called by wire:poll.30s on the chart section.
     * Recomputes everything + dispatches a browser event so
     * Alpine.js / Chart.js can update the canvas without a full DOM patch.
     */
    public function refreshChart(): void
    {
        $this->loadDashboardMetrics();
        $this->syncChartData();

        $this->dispatch('chartDataUpdated', labels: $this->chartLabels, values: $this->chartValues);
    }

    private function syncChartData(): void
    {
        $this->chartLabels = $this->dailyViews['labels'];
        $this->chartValues = $this->dailyViews['values'];
    }

    private function loadDashboardMetrics(): void
    {
        $this->liveUpdateTimestamp = now()->locale('id')->isoFormat('DD MMM YYYY HH:mm').' WIB';
        $this->stats = $this->computeStats();
        $this->trendingArticles = $this->computeTrendingArticles();
        $this->dailyViews = $this->computeDailyViews();
        $this->popularArticles = $this->computePopularArticles();
        $this->recentComments = $this->computeRecentComments();
        $this->categoryDistribution = $this->computeCategoryDistribution();
    }

    private function computeStats(): array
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
    private function computeTrendingArticles(): Collection
    {
        $weekAgo = Carbon::now()->subDays(7);

        return Article::query()
            ->select('articles.id', 'articles.title', 'articles.slug', 'articles.category_id', 'articles.user_id', 'articles.views')
            ->with(['category:id,name', 'user:id,name'])
            ->where('status', 'published')
            ->where('published_at', '>=', $weekAgo)
            ->withCount(['likes as recent_likes' => fn ($q) => $q->where('created_at', '>=', $weekAgo)])
            ->selectRaw('(views * 0.4 + (SELECT COUNT(*) FROM article_likes WHERE article_likes.article_id = articles.id AND article_likes.created_at >= ?) * 0.6) as trending_score', [$weekAgo])
            ->orderByDesc('trending_score')
            ->take(3)
            ->get();
    }

    /**
     * Aggregate page_views for the past 7 days, grouped by date.
     * Uses PHP-side Carbon grouping to avoid DATE() timezone mismatches.
     *
     * @return array{labels: list<string>, values: list<int>, max: int}
     */
    private function computeDailyViews(): array
    {
        $days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days->push([
                'label' => $date->format('d M'),
                'key' => $date->format('Y-m-d'),
                'count' => 0,
            ]);
        }

        $viewsByKey = PageView::query()
            ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->get()
            ->groupBy(fn (PageView $pv) => $pv->created_at->format('Y-m-d'))
            ->map(fn ($group) => $group->count());

        foreach ($days as &$day) {
            if ($viewsByKey->has($day['key'])) {
                $day['count'] = (int) $viewsByKey[$day['key']];
            }
        }
        unset($day);

        $labels = array_column($days->toArray(), 'label');
        $values = array_column($days->toArray(), 'count');
        $max = max(array_merge($values, [1]));

        return [
            'labels' => $labels,
            'values' => $values,
            'max' => $max,
        ];
    }

    private function computePopularArticles(): Collection
    {
        return Article::with(['category', 'user'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
    }

    private function computeRecentComments(): Collection
    {
        return ArticleComment::with(['user', 'article'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    }

    private function computeCategoryDistribution(): Collection
    {
        return Category::withCount('articles')
            ->orderBy('articles_count', 'desc')
            ->get();
    }
}
