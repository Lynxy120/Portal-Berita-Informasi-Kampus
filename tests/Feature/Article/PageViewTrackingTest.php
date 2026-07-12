<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\PageView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->category = Category::factory()->create();
    $this->editor = User::factory()->editor()->create();
    $this->article = Article::factory()->published()->create([
        'user_id' => $this->editor->id,
        'category_id' => $this->category->id,
        'views' => 0,
    ]);
});

describe('Web Article Detail PageView Tracking', function () {
    it('creates a page_view record when article is viewed', function () {
        $this->get(route('articles.show', $this->article->slug));

        expect(PageView::count())->toBe(1);
        expect(PageView::first()->article_id)->toBe($this->article->id);
    });

    it('increments both views column and page_views table', function () {
        $this->get(route('articles.show', $this->article->slug));

        $this->article->refresh();
        expect($this->article->views)->toBe(1);
        expect(PageView::count())->toBe(1);
    });

    it('records user_id for authenticated visitors', function () {
        $reader = User::factory()->reader()->create();

        $this->actingAs($reader)
            ->get(route('articles.show', $this->article->slug));

        $pageView = PageView::first();
        expect($pageView->user_id)->toBe($reader->id);
    });

    it('records null user_id for guest visitors', function () {
        $this->get(route('articles.show', $this->article->slug));

        $pageView = PageView::first();
        expect($pageView->user_id)->toBeNull();
    });

    it('records ip_address', function () {
        $this->get(route('articles.show', $this->article->slug));

        $pageView = PageView::first();
        expect($pageView->ip_address)->not->toBeNull();
    });

    it('creates separate page_view records for multiple views', function () {
        $this->get(route('articles.show', $this->article->slug));
        $this->get(route('articles.show', $this->article->slug));

        expect(PageView::count())->toBe(2);
        $this->article->refresh();
        expect($this->article->views)->toBe(2);
    });
});

describe('API Article Detail PageView Tracking', function () {
    it('creates a page_view record when article is viewed via API', function () {
        $this->getJson(route('api.articles.show', $this->article->slug));

        expect(PageView::count())->toBe(1);
        expect(PageView::first()->article_id)->toBe($this->article->id);
    });

    it('increments both views column and page_views table via API', function () {
        $this->getJson(route('api.articles.show', $this->article->slug));

        $this->article->refresh();
        expect($this->article->views)->toBe(1);
        expect(PageView::count())->toBe(1);
    });

    it('records user_id for authenticated API visitors', function () {
        $reader = User::factory()->reader()->create();

        $this->actingAs($reader, 'sanctum')
            ->getJson(route('api.articles.show', $this->article->slug));

        $pageView = PageView::first();
        expect($pageView->user_id)->toBe($reader->id);
    });

    it('records null user_id for guest API visitors', function () {
        $this->getJson(route('api.articles.show', $this->article->slug));

        $pageView = PageView::first();
        expect($pageView->user_id)->toBeNull();
    });
});
