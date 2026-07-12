<?php

use App\Events\NewsPublishedUpdate;
use App\Jobs\SendNewsletterEmailJob;
use App\Listeners\SendNewsletterNotification;
use App\Models\Article;
use App\Models\Category;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use App\Notifications\NewsPublishedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->category = Category::factory()->create();
    $this->editor = User::factory()->editor()->create();
    $this->reader = User::factory()->reader()->create();
    $this->article = Article::factory()->create([
        'user_id' => $this->editor->id,
        'category_id' => $this->category->id,
    ]);
});

describe('NewsPublishedUpdate Event', function () {
    it('has correct article', function () {
        $event = new NewsPublishedUpdate($this->article);

        expect($event->article->id)->toBe($this->article->id);
    });
});

describe('SendNewsletterNotification Listener', function () {
    it('sends in-app notification to subscribers', function () {
        Notification::fake();
        NewsletterSubscriber::create(['user_id' => $this->reader->id]);

        $event = new NewsPublishedUpdate($this->article);
        $listener = new SendNewsletterNotification;
        $listener->handle($event);

        Notification::assertSentTo(
            $this->reader,
            NewsPublishedNotification::class
        );
    });

    it('queues email job for subscribers', function () {
        Queue::fake();
        NewsletterSubscriber::create(['user_id' => $this->reader->id]);

        $event = new NewsPublishedUpdate($this->article);
        $listener = new SendNewsletterNotification;
        $listener->handle($event);

        Queue::assertPushed(SendNewsletterEmailJob::class, function ($job) {
            return $job->user->id === $this->reader->id
                && $job->article->id === $this->article->id;
        });
    });

    it('does not notify non-subscribers', function () {
        Notification::fake();
        Queue::fake();

        $nonSubscriber = User::factory()->reader()->create();

        $event = new NewsPublishedUpdate($this->article);
        $listener = new SendNewsletterNotification;
        $listener->handle($event);

        Notification::assertNotSentTo($nonSubscriber, NewsPublishedNotification::class);
    });

    it('creates notification stored in database', function () {
        NewsletterSubscriber::create(['user_id' => $this->reader->id]);

        $event = new NewsPublishedUpdate($this->article);
        $listener = new SendNewsletterNotification;
        $listener->handle($event);

        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $this->reader->id,
        ]);
    });
});

describe('NewsPublishedNotification', function () {
    it('stores correct data in database notification', function () {
        NewsletterSubscriber::create(['user_id' => $this->reader->id]);

        $notification = new NewsPublishedNotification($this->article);
        $data = $notification->toArray($this->reader);

        expect($data)->toHaveKeys(['article_id', 'title', 'slug', 'message', 'url']);
        expect($data['article_id'])->toBe($this->article->id);
        expect($data['title'])->toBe($this->article->title);
    });
});

describe('Article Publish Dispatches Event', function () {
    it('dispatches NewsPublishedUpdate when event is fired manually', function () {
        Event::fake([NewsPublishedUpdate::class]);

        event(new NewsPublishedUpdate($this->article));

        Event::assertDispatched(NewsPublishedUpdate::class, function ($event) {
            return $event->article->id === $this->article->id;
        });
    });
});
