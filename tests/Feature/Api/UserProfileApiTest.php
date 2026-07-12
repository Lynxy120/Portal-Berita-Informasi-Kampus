<?php

use App\Models\Article;
use App\Models\ArticleLike;
use App\Models\Category;
use App\Models\User;
use App\Notifications\NewsPublishedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->reader = User::factory()->reader()->create();
    $this->category = Category::factory()->create();
});

describe('Extended User Profile API', function () {
    it('requires authentication', function () {
        $this->getJson(route('api.user.profile'))
            ->assertUnauthorized();
    });

    it('returns user profile with all required fields', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.user.profile'));

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'email',
                    'avatar',
                    'role',
                    'joined_at',
                    'articles_count',
                    'liked_articles_count',
                    'liked_articles',
                    'notifications',
                    'unread_notifications_count',
                ],
            ]);
    });

    it('returns joined_at as ISO timestamp', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.user.profile'));

        $response->assertOk()
            ->assertJsonPath('data.joined_at', $this->reader->created_at->toISOString());
    });

    it('returns liked articles with full data', function () {
        $editor = User::factory()->editor()->create();
        $article = Article::factory()->published()->create([
            'user_id' => $editor->id,
            'category_id' => $this->category->id,
        ]);
        ArticleLike::create([
            'article_id' => $article->id,
            'user_id' => $this->reader->id,
        ]);

        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.user.profile'));

        $response->assertOk();
        $likedArticles = $response->json('data.liked_articles');
        expect($likedArticles)->toHaveCount(1);
        expect($likedArticles[0]['title'])->toBe($article->title);
    });

    it('does not include draft articles in liked_articles', function () {
        $editor = User::factory()->editor()->create();
        $draft = Article::factory()->draft()->create([
            'user_id' => $editor->id,
            'category_id' => $this->category->id,
        ]);
        ArticleLike::create([
            'article_id' => $draft->id,
            'user_id' => $this->reader->id,
        ]);

        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.user.profile'));

        $response->assertOk();
        expect($response->json('data.liked_articles'))->toHaveCount(0);
    });

    it('returns notifications with is_read field', function () {
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.user.profile'));

        $response->assertOk();
        $notifications = $response->json('data.notifications');
        expect($notifications)->toHaveCount(1);
        expect($notifications[0]['is_read'])->toBeFalse();
        expect($notifications[0])->toHaveKeys(['id', 'type', 'data', 'is_read', 'read_at', 'created_at']);
    });

    it('returns correct unread_notifications_count', function () {
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.user.profile'));

        $response->assertOk()
            ->assertJsonPath('data.unread_notifications_count', 1);
    });

    it('returns empty liked_articles when user has no likes', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.user.profile'));

        $response->assertOk();
        expect($response->json('data.liked_articles'))->toHaveCount(0);
        expect($response->json('data.liked_articles_count'))->toBe(0);
    });

    it('returns empty notifications when user has none', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.user.profile'));

        $response->assertOk();
        expect($response->json('data.notifications'))->toHaveCount(0);
        expect($response->json('data.unread_notifications_count'))->toBe(0);
    });
});

describe('Mark Notification Read API', function () {
    it('requires authentication to mark read', function () {
        $this->putJson(route('api.user.notifications.read', 'some-id'))
            ->assertUnauthorized();
    });

    it('marks a notification as read', function () {
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        $notification = $this->reader->notifications()->first();

        $response = $this->actingAs($this->reader, 'sanctum')
            ->putJson(route('api.user.notifications.read', $notification->id));

        $response->assertOk()
            ->assertJsonPath('status', 'success');

        $notification->refresh();
        expect($notification->read_at)->not->toBeNull();
    });

    it('returns 404 for non-existent notification', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->putJson(route('api.user.notifications.read', 'non-existent-id'));

        $response->assertNotFound();
    });

    it('cannot mark other user notification as read', function () {
        $otherUser = User::factory()->reader()->create();
        $otherUser->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        $notification = $otherUser->notifications()->first();

        $response = $this->actingAs($this->reader, 'sanctum')
            ->putJson(route('api.user.notifications.read', $notification->id));

        $response->assertNotFound();
    });
});

describe('Mark All Notifications Read API', function () {
    it('requires authentication', function () {
        $this->putJson(route('api.user.notifications.read-all'))
            ->assertUnauthorized();
    });

    it('marks all notifications as read', function () {
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        $response = $this->actingAs($this->reader, 'sanctum')
            ->putJson(route('api.user.notifications.read-all'));

        $response->assertOk()
            ->assertJsonPath('status', 'success');

        $unreadCount = $this->reader->notifications()->whereNull('read_at')->count();
        expect($unreadCount)->toBe(0);
    });

    it('only marks current user notifications as read', function () {
        $otherUser = User::factory()->reader()->create();
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );
        $otherUser->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        $this->actingAs($this->reader, 'sanctum')
            ->putJson(route('api.user.notifications.read-all'))
            ->assertOk();

        $otherUnread = $otherUser->notifications()->whereNull('read_at')->count();
        expect($otherUnread)->toBe(1);
    });
});
