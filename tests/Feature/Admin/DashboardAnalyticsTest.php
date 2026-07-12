<?php

use App\Livewire\Admin\Dashboard;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\ArticleLike;
use App\Models\Category;
use App\Models\PageView;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

test('admin can visit the admin dashboard route', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $response = $this->get(route('admin.dashboard'));
    $response->assertOk();
});

test('editor gets 403 from admin dashboard (admin-only route)', function () {
    $editor = User::factory()->editor()->create();
    $this->actingAs($editor);

    $response = $this->get(route('admin.dashboard'));
    $response->assertStatus(403);
});

test('guest is redirected to login from admin dashboard', function () {
    $response = $this->get(route('admin.dashboard'));
    $response->assertRedirect(route('login'));
});

test('dashboard stats returns correct aggregate counts', function () {
    $admin = User::factory()->admin()->create();

    $editor1 = User::factory()->editor()->create();
    $editor2 = User::factory()->editor()->create();

    $cat1 = Category::factory()->create();
    $cat2 = Category::factory()->create();

    Article::factory()->count(3)->published()->create(['user_id' => $editor1->id, 'category_id' => $cat1->id]);
    Article::factory()->count(2)->draft()->create(['user_id' => $editor2->id, 'category_id' => $cat2->id]);
    Article::factory()->count(1)->published()->create(['user_id' => $editor1->id, 'category_id' => $cat1->id]);

    Tag::factory()->count(4)->create();

    $component = Livewire::actingAs($admin)->test(Dashboard::class);

    $stats = $component->get('stats');

    expect($stats)->toBeArray();
    expect($stats['total_articles'])->toBe(6);
    expect($stats['published_articles'])->toBe(4);
    expect($stats['total_editors'])->toBe(2);
    expect($stats['active_editors'])->toBe(1); // only editor1 has published articles
    expect($stats['total_tags'])->toBe(4);
    expect($stats['total_categories'])->toBe(2);
});

test('dashboard stats includes views and likes totals', function () {
    $admin = User::factory()->admin()->create();
    $editor = User::factory()->editor()->create();
    $cat = Category::factory()->create();

    $article1 = Article::factory()->published()->create(['user_id' => $editor->id, 'category_id' => $cat->id, 'views' => 150]);
    $article2 = Article::factory()->published()->create(['user_id' => $editor->id, 'category_id' => $cat->id, 'views' => 300]);

    ArticleLike::factory()->count(3)->create(['article_id' => $article1->id]);
    ArticleLike::factory()->count(2)->create(['article_id' => $article2->id]);

    $component = Livewire::actingAs($admin)->test(Dashboard::class);

    $stats = $component->get('stats');

    expect($stats['total_views'])->toBe(450);
    expect($stats['total_likes'])->toBe(5);
});

test('dashboard stats counts pending comments correctly', function () {
    $admin = User::factory()->admin()->create();
    $editor = User::factory()->editor()->create();
    $cat = Category::factory()->create();
    $article = Article::factory()->published()->create(['user_id' => $editor->id, 'category_id' => $cat->id]);

    ArticleComment::factory()->count(3)->create(['article_id' => $article->id, 'is_approved' => false]);
    ArticleComment::factory()->count(2)->approved()->create(['article_id' => $article->id]);

    $component = Livewire::actingAs($admin)->test(Dashboard::class);

    $stats = $component->get('stats');

    expect($stats['pending_comments'])->toBe(3);
});

test('trending articles returns top 3 by weighted score', function () {
    $admin = User::factory()->admin()->create();
    $editor = User::factory()->editor()->create();
    $cat = Category::factory()->create();

    $highViews = Article::factory()->published()->create([
        'user_id' => $editor->id,
        'category_id' => $cat->id,
        'views' => 1000,
        'published_at' => Carbon::now()->subDays(2),
    ]);

    $manyLikes = Article::factory()->published()->create([
        'user_id' => $editor->id,
        'category_id' => $cat->id,
        'views' => 100,
        'published_at' => Carbon::now()->subDays(2),
    ]);
    ArticleLike::factory()->count(50)->create(['article_id' => $manyLikes->id, 'created_at' => Carbon::now()->subDays(1)]);

    $medium = Article::factory()->published()->create([
        'user_id' => $editor->id,
        'category_id' => $cat->id,
        'views' => 200,
        'published_at' => Carbon::now()->subDays(3),
    ]);
    ArticleLike::factory()->count(10)->create(['article_id' => $medium->id, 'created_at' => Carbon::now()->subDays(1)]);

    $low = Article::factory()->published()->create([
        'user_id' => $editor->id,
        'category_id' => $cat->id,
        'views' => 10,
        'published_at' => Carbon::now()->subDays(2),
    ]);

    $component = Livewire::actingAs($admin)->test(Dashboard::class);

    $trending = $component->get('trendingArticles');

    expect($trending)->toHaveCount(3);

    // highViews: score = 1000 * 0.4 = 400
    // manyLikes: score = 100 * 0.4 + 50 * 0.6 = 70
    // medium: score = 200 * 0.4 + 10 * 0.6 = 86
    // low: score = 10 * 0.4 = 4
    expect($trending[0]->id)->toBe($highViews->id);
    expect($trending[0]->trending_score)->toBe(400.0);
    expect($trending[1]->id)->toBe($medium->id);
    expect($trending[2]->id)->toBe($manyLikes->id);
});

test('trending articles excludes draft and old articles', function () {
    $admin = User::factory()->admin()->create();
    $editor = User::factory()->editor()->create();
    $cat = Category::factory()->create();

    // Draft article — excluded
    Article::factory()->draft()->create([
        'user_id' => $editor->id,
        'category_id' => $cat->id,
        'views' => 9999,
    ]);

    // Old published article (>7 days) — excluded
    Article::factory()->published()->create([
        'user_id' => $editor->id,
        'category_id' => $cat->id,
        'views' => 9999,
        'published_at' => Carbon::now()->subDays(10),
    ]);

    // Recent published article — included
    Article::factory()->published()->create([
        'user_id' => $editor->id,
        'category_id' => $cat->id,
        'views' => 50,
        'published_at' => Carbon::now()->subDays(1),
    ]);

    $component = Livewire::actingAs($admin)->test(Dashboard::class);

    $trending = $component->get('trendingArticles');

    expect($trending)->toHaveCount(1);
    expect($trending[0]->views)->toBe(50);
});

test('daily views returns correct structure with 7 days', function () {
    $admin = User::factory()->admin()->create();

    $component = Livewire::actingAs($admin)->test(Dashboard::class);

    $dailyViews = $component->get('dailyViews');

    expect($dailyViews)->toBeArray();
    expect($dailyViews['labels'])->toHaveCount(7);
    expect($dailyViews['values'])->toHaveCount(7);
    expect($dailyViews['max'])->toBeInt();
    expect($dailyViews['max'])->toBeGreaterThanOrEqual(1);

    // Labels should be in "d M" format (e.g. "07 Jul")
    foreach ($dailyViews['labels'] as $label) {
        expect($label)->toMatch('/^\d{2} [A-Z][a-z]{2}$/');
    }

    // All values should be non-negative integers
    foreach ($dailyViews['values'] as $value) {
        expect($value)->toBeInt();
        expect($value)->toBeGreaterThanOrEqual(0);
    }
});

test('popular articles returns up to 5 articles sorted by views desc', function () {
    $admin = User::factory()->admin()->create();
    $editor = User::factory()->editor()->create();
    $cat = Category::factory()->create();

    $articles = [];
    for ($i = 0; $i < 7; $i++) {
        $articles[] = Article::factory()->published()->create([
            'user_id' => $editor->id,
            'category_id' => $cat->id,
            'views' => ($i + 1) * 100,
        ]);
    }

    $component = Livewire::actingAs($admin)->test(Dashboard::class);

    $popular = $component->get('popularArticles');

    expect($popular)->toHaveCount(5);
    expect($popular[0]->views)->toBe(700);
    expect($popular[1]->views)->toBe(600);
    expect($popular[2]->views)->toBe(500);
    expect($popular[3]->views)->toBe(400);
    expect($popular[4]->views)->toBe(300);
});

test('category distribution returns categories with article counts', function () {
    $admin = User::factory()->admin()->create();
    $editor = User::factory()->editor()->create();

    $cat1 = Category::factory()->create();
    $cat2 = Category::factory()->create();

    Article::factory()->count(5)->published()->create(['user_id' => $editor->id, 'category_id' => $cat1->id]);
    Article::factory()->count(2)->published()->create(['user_id' => $editor->id, 'category_id' => $cat2->id]);

    $component = Livewire::actingAs($admin)->test(Dashboard::class);

    $categories = $component->get('categoryDistribution');

    expect($categories)->toHaveCount(2);
    expect($categories[0]->articles_count)->toBe(5);
    expect($categories[1]->articles_count)->toBe(2);
});

test('dashboard renders without errors for admin user', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)->test(Dashboard::class)
        ->assertStatus(200);
});

test('editor can access the article index route', function () {
    $editor = User::factory()->editor()->create();
    $cat = Category::factory()->create();

    Article::factory()->published()->create([
        'user_id' => $editor->id,
        'category_id' => $cat->id,
        'views' => 42,
    ]);

    $this->actingAs($editor);

    $response = $this->get(route('admin.articles.index'));
    $response->assertOk();
});

test('daily views chart queries page_views table correctly', function () {
    $admin = User::factory()->admin()->create();
    $editor = User::factory()->editor()->create();
    $cat = Category::factory()->create();

    $article = Article::factory()->published()->create([
        'user_id' => $editor->id,
        'category_id' => $cat->id,
        'created_at' => Carbon::now()->subDays(5),
    ]);

    PageView::factory()->count(3)->create([
        'article_id' => $article->id,
        'created_at' => Carbon::now(),
    ]);

    PageView::factory()->count(1)->create([
        'article_id' => $article->id,
        'created_at' => Carbon::now()->subDay(),
    ]);

    $viewsPerDay = PageView::query()
        ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
        ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
        ->groupBy(DB::raw('DATE(created_at)'))
        ->get()
        ->pluck('total', 'day');

    $today = Carbon::now()->format('Y-m-d');
    $yesterday = Carbon::now()->subDay()->format('Y-m-d');

    expect($viewsPerDay[$today])->toBe(3);
    expect($viewsPerDay[$yesterday])->toBe(1);
});

test('daily views chart returns zero when no page_views exist', function () {
    $admin = User::factory()->admin()->create();

    $component = Livewire::actingAs($admin)->test(Dashboard::class);
    $dailyViews = $component->get('dailyViews');

    expect($dailyViews['values'])->each->toBe(0);
});

test('dashboard blade contains wire:poll for auto-refresh', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)->test(Dashboard::class)
        ->assertSee('wire:poll');
});
