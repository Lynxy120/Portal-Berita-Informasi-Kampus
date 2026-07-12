<?php

use App\Livewire\Profile\Index;
use App\Models\Article;
use App\Models\ArticleLike;
use App\Models\Category;
use App\Models\User;
use App\Notifications\NewsPublishedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->reader = User::factory()->reader()->create();
    $this->category = Category::factory()->create();
});

describe('Profile Page Access', function () {
    it('requires authentication', function () {
        $this->get(route('profile'))
            ->assertRedirect(route('login'));
    });

    it('renders the profile page for authenticated user', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->assertStatus(200)
            ->assertSee($this->reader->name)
            ->assertSee($this->reader->email);
    });

    it('displays correct user role', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->assertSee('Reader');
    });

    it('displays join date', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->assertSee($this->reader->created_at->format('d M Y'));
    });

    it('displays article and like counts', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->assertSee('Artikel Ditulis')
            ->assertSee('Artikel Disukai');
    });
});

describe('Profile Tab Switching', function () {
    it('starts on profile tab', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->assertSet('activeTab', 'profile');
    });

    it('can switch to liked tab', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('switchTab', 'liked')
            ->assertSet('activeTab', 'liked');
    });

    it('can switch to notifications tab', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('switchTab', 'notifications')
            ->assertSet('activeTab', 'notifications');
    });
});

describe('Profile Edit', function () {
    it('pre-fills name and email from user', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->assertSet('name', $this->reader->name)
            ->assertSet('email', $this->reader->email);
    });

    it('can update profile name', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->set('name', 'Updated Name')
            ->call('updateProfile');

        $this->reader->refresh();
        expect($this->reader->name)->toBe('Updated Name');
    });

    it('can update profile email', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->set('email', 'newemail@test.com')
            ->call('updateProfile');

        $this->reader->refresh();
        expect($this->reader->email)->toBe('newemail@test.com');
    });

    it('validates name is required', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->set('name', '')
            ->call('updateProfile')
            ->assertHasErrors(['name']);
    });

    it('validates email is required', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->set('email', '')
            ->call('updateProfile')
            ->assertHasErrors(['email']);
    });

    it('validates email format', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->set('email', 'not-an-email')
            ->call('updateProfile')
            ->assertHasErrors(['email']);
    });

    it('validates email uniqueness', function () {
        User::factory()->create(['email' => 'taken@test.com']);

        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->set('email', 'taken@test.com')
            ->call('updateProfile')
            ->assertHasErrors(['email']);
    });

    it('allows keeping same email on update', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->set('email', $this->reader->email)
            ->call('updateProfile')
            ->assertHasNoErrors();
    });
});

describe('Liked News Tab', function () {
    it('shows empty state when no liked articles', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('switchTab', 'liked')
            ->assertSee('Anda belum menyukai artikel apa pun');
    });

    it('displays liked articles', function () {
        $editor = User::factory()->editor()->create();
        $article = Article::factory()->published()->create([
            'user_id' => $editor->id,
            'category_id' => $this->category->id,
        ]);
        ArticleLike::create([
            'article_id' => $article->id,
            'user_id' => $this->reader->id,
        ]);

        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('switchTab', 'liked')
            ->assertSee($article->title)
            ->assertSee($this->category->name);
    });

    it('shows correct liked articles count', function () {
        $editor = User::factory()->editor()->create();
        $article = Article::factory()->published()->create([
            'user_id' => $editor->id,
            'category_id' => $this->category->id,
        ]);
        ArticleLike::create([
            'article_id' => $article->id,
            'user_id' => $this->reader->id,
        ]);

        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->assertSee('1');
    });

    it('does not show unliked articles', function () {
        $editor = User::factory()->editor()->create();
        $article = Article::factory()->published()->create([
            'user_id' => $editor->id,
            'category_id' => $this->category->id,
            'title' => 'UnlikedArticle',
        ]);

        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('switchTab', 'liked')
            ->assertDontSee('UnlikedArticle');
    });
});

describe('Notifications Tab', function () {
    it('shows empty state when no notifications', function () {
        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('switchTab', 'notifications')
            ->assertSee('Belum ada notifikasi');
    });

    it('displays notifications', function () {
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('switchTab', 'notifications')
            ->assertSee('Artikel baru');
    });

    it('shows unread count badge', function () {
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('switchTab', 'notifications')
            ->assertSee('Tandai semua sudah dibaca');
    });

    it('can mark notification as read', function () {
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        $notification = $this->reader->notifications()->first();

        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('markNotificationRead', $notification->id);

        $notification->refresh();
        expect($notification->read_at)->not->toBeNull();
    });

    it('can mark all notifications as read', function () {
        $this->reader->notify(
            new NewsPublishedNotification(
                Article::factory()->published()->create([
                    'user_id' => User::factory()->editor()->create()->id,
                    'category_id' => $this->category->id,
                ])
            )
        );

        Livewire::actingAs($this->reader)
            ->test(Index::class)
            ->call('markAllNotificationsRead');

        $unreadCount = $this->reader->notifications()->whereNull('read_at')->count();
        expect($unreadCount)->toBe(0);
    });
});
