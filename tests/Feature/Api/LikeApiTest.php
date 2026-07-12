<?php

use App\Models\Article;
use App\Models\ArticleLike;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->category = Category::factory()->create();
    $this->article = Article::factory()->published()->create([
        'category_id' => $this->category->id,
    ]);
    $this->reader = User::factory()->reader()->create();
});

describe('Like Toggle API', function () {
    it('requires authentication to like', function () {
        $response = $this->postJson(route('api.articles.like', $this->article->id));

        $response->assertUnauthorized();
    });

    it('can toggle like on a published article', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.articles.like', $this->article->id));

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'liked' => true,
                ],
            ]);

        $this->assertDatabaseHas('article_likes', [
            'article_id' => $this->article->id,
            'user_id' => $this->reader->id,
        ]);
    });

    it('can unlike a previously liked article', function () {
        ArticleLike::create([
            'article_id' => $this->article->id,
            'user_id' => $this->reader->id,
        ]);

        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.articles.like', $this->article->id));

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'liked' => false,
                ],
            ]);

        $this->assertDatabaseMissing('article_likes', [
            'article_id' => $this->article->id,
            'user_id' => $this->reader->id,
        ]);
    });

    it('returns correct likes count after toggle', function () {
        $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.articles.like', $this->article->id))
            ->assertJsonPath('data.likes_count', 1);

        $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.articles.like', $this->article->id))
            ->assertJsonPath('data.likes_count', 0);
    });

    it('returns 404 for non-existent article', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.articles.like', 99999));

        $response->assertNotFound();
    });

    it('returns 404 for draft article', function () {
        $draft = Article::factory()->draft()->create([
            'category_id' => $this->category->id,
        ]);

        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.articles.like', $draft->id));

        $response->assertNotFound();
    });
});

describe('Article Resource Likes Field', function () {
    it('includes likes_count in article API response', function () {
        ArticleLike::create([
            'article_id' => $this->article->id,
            'user_id' => $this->reader->id,
        ]);

        $response = $this->getJson(route('api.articles.show', $this->article->slug));

        $response->assertOk()
            ->assertJsonPath('data.likes_count', 1)
            ->assertJsonPath('data.is_liked', false);
    });

    it('shows is_liked true for authenticated user who liked', function () {
        ArticleLike::create([
            'article_id' => $this->article->id,
            'user_id' => $this->reader->id,
        ]);

        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.articles.show', $this->article->slug));

        $response->assertOk()
            ->assertJsonPath('data.is_liked', true);
    });
});
