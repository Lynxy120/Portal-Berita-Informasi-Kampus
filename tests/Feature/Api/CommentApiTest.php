<?php

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Category;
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
    $this->reader = User::factory()->reader()->create();
});

describe('Comment List API', function () {
    it('returns approved comments for an article', function () {
        ArticleComment::factory()->approved()->create([
            'article_id' => $this->article->id,
        ]);

        $response = $this->getJson(route('api.articles.comments.index', $this->article->id));

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'content', 'created_at', 'user'],
                ],
            ]);
    });

    it('does not return unapproved comments', function () {
        ArticleComment::factory()->create([
            'article_id' => $this->article->id,
            'is_approved' => false,
        ]);

        $response = $this->getJson(route('api.articles.comments.index', $this->article->id));

        $response->assertOk();
        expect($response->json('data'))->toHaveCount(0);
    });

    it('returns empty array for article with no comments', function () {
        $response = $this->getJson(route('api.articles.comments.index', $this->article->id));

        $response->assertOk();
        expect($response->json('data'))->toHaveCount(0);
    });
});

describe('Comment Store API', function () {
    it('requires authentication to post comment', function () {
        $response = $this->postJson(route('api.comments.store', $this->article->id), [
            'content' => 'This is a comment',
        ]);

        $response->assertUnauthorized();
    });

    it('can post a comment on a published article', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.comments.store', $this->article->id), [
                'content' => 'This is a great article!',
            ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.is_approved', false);

        $this->assertDatabaseHas('article_comments', [
            'article_id' => $this->article->id,
            'user_id' => $this->reader->id,
            'content' => 'This is a great article!',
            'is_approved' => 0,
        ]);
    });

    it('returns 404 when commenting on non-existent article', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.comments.store', 99999), [
                'content' => 'Comment on non-existent',
            ]);

        $response->assertNotFound();
    });

    it('returns 404 when commenting on draft article', function () {
        $draft = Article::factory()->draft()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.comments.store', $draft->id), [
                'content' => 'Comment on draft',
            ]);

        $response->assertNotFound();
    });

    it('validates content is required', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.comments.store', $this->article->id), []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('content');
    });

    it('validates content max length', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.comments.store', $this->article->id), [
                'content' => str_repeat('a', 1001),
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('content');
    });
});
