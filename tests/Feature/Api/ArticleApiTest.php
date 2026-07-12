<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->category = Category::factory()->create();
    $this->editor = User::factory()->editor()->create();
    $this->article = Article::factory()->published()->create([
        'user_id' => $this->editor->id,
        'category_id' => $this->category->id,
    ]);
});

describe('Article List API', function () {
    it('returns published articles paginated', function () {
        $response = $this->getJson(route('api.articles.index'));

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => ['id', 'title', 'slug', 'content', 'category', 'author'],
                ],
            ]);
    });

    it('does not include draft articles in listing', function () {
        Article::factory()->draft()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->getJson(route('api.articles.index'));

        $response->assertOk();
        $data = $response->json('data');
        $draftIds = collect($data)->pluck('id')->all();

        expect($draftIds)->not->toContain(Article::where('status', 'draft')->first()->id);
    });

    it('filters articles by search query', function () {
        $uniqueTitle = 'Unique Searchable Title '.Str::random(8);
        Article::factory()->published()->create([
            'title' => $uniqueTitle,
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->getJson(route('api.articles.index', ['search' => $uniqueTitle]));

        $response->assertOk();
        $titles = collect($response->json('data'))->pluck('title')->all();
        expect($titles)->toContain($uniqueTitle);
    });

    it('filters articles by category_id', function () {
        $otherCategory = Category::factory()->create();
        Article::factory()->published()->create([
            'user_id' => $this->editor->id,
            'category_id' => $otherCategory->id,
        ]);

        $response = $this->getJson(route('api.articles.index', ['category_id' => $this->category->id]));

        $response->assertOk();
        foreach ($response->json('data') as $item) {
            expect($item['category']['id'])->toBe($this->category->id);
        }
    });
});

describe('Featured Articles API', function () {
    it('returns only featured articles', function () {
        Article::factory()->published()->create([
            'is_featured' => true,
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->getJson(route('api.articles.featured'));

        $response->assertOk()
            ->assertJsonPath('status', 'success');

        foreach ($response->json('data') as $item) {
            expect($item['is_featured'])->toBeTrue();
        }
    });

    it('returns maximum 3 featured articles', function () {
        Article::factory()->count(5)->published()->create([
            'is_featured' => true,
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->getJson(route('api.articles.featured'));

        $response->assertOk();
        expect($response->json('data'))->toHaveCount(3);
    });
});

describe('Article Detail API', function () {
    it('returns article detail by slug', function () {
        $response = $this->getJson(route('api.articles.show', $this->article->slug));

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', $this->article->slug);
    });

    it('increments view count on show', function () {
        $initialViews = $this->article->views;

        $this->getJson(route('api.articles.show', $this->article->slug));

        $this->article->refresh();
        expect($this->article->views)->toBe($initialViews + 1);
    });

    it('returns 404 for non-existent slug', function () {
        $response = $this->getJson(route('api.articles.show', 'non-existent-slug'));

        $response->assertNotFound();
    });

    it('returns 404 for draft article slug', function () {
        $draft = Article::factory()->draft()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->getJson(route('api.articles.show', $draft->slug));

        $response->assertNotFound();
    });

    it('includes category, author, and tags in response', function () {
        $tag = Tag::factory()->create();
        $this->article->tags()->attach($tag);

        $response = $this->getJson(route('api.articles.show', $this->article->slug));

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'category' => ['id', 'name'],
                    'author' => ['name'],
                    'tags',
                ],
            ]);
    });
});

describe('Article API Validation', function () {
    it('returns articles with correct structure', function () {
        $response = $this->getJson(route('api.articles.index'));

        $response->assertOk()
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'slug',
                        'excerpt',
                        'content',
                        'thumbnail_url',
                        'views',
                        'likes_count',
                        'is_liked',
                        'is_featured',
                        'published_at',
                        'category',
                        'author',
                        'tags',
                        'music_track',
                    ],
                ],
            ]);
    });
});
