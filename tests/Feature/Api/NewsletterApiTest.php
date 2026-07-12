<?php

use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->reader = User::factory()->reader()->create();
});

describe('Newsletter Subscribe API', function () {
    it('requires authentication to subscribe', function () {
        $response = $this->postJson(route('api.newsletter.subscribe'));

        $response->assertUnauthorized();
    });

    it('can subscribe to newsletter', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.newsletter.subscribe'));

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'subscribed' => true,
                ],
            ]);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'user_id' => $this->reader->id,
        ]);
    });

    it('can unsubscribe from newsletter', function () {
        NewsletterSubscriber::create(['user_id' => $this->reader->id]);

        $response = $this->actingAs($this->reader, 'sanctum')
            ->postJson(route('api.newsletter.subscribe'));

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'subscribed' => false,
                ],
            ]);

        $this->assertDatabaseMissing('newsletter_subscribers', [
            'user_id' => $this->reader->id,
        ]);
    });
});

describe('User Profile API', function () {
    it('requires authentication', function () {
        $response = $this->getJson(route('api.user.profile'));

        $response->assertUnauthorized();
    });

    it('returns user profile with notifications', function () {
        $response = $this->actingAs($this->reader, 'sanctum')
            ->getJson(route('api.user.profile'));

        $response->assertOk()
            ->assertJsonStructure([
                'status',
                'data' => [
                    'id',
                    'name',
                    'email',
                    'avatar',
                    'role',
                    'articles_count',
                    'liked_articles_count',
                    'notifications',
                ],
            ]);
    });
});
