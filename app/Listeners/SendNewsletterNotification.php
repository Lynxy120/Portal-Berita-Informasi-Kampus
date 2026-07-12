<?php

namespace App\Listeners;

use App\Events\NewsPublishedUpdate;
use App\Jobs\SendNewsletterEmailJob;
use App\Models\NewsletterSubscriber;
use App\Notifications\NewsPublishedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendNewsletterNotification implements ShouldQueue
{
    public function handle(NewsPublishedUpdate $event): void
    {
        $article = $event->article;

        $subscribers = NewsletterSubscriber::with('user')
            ->whereHas('user', fn ($q) => $q->where('role', 'reader'))
            ->get();

        foreach ($subscribers as $subscriber) {
            $user = $subscriber->user;

            if (! $user) {
                continue;
            }

            // Store in-app notification
            Notification::send($user, new NewsPublishedNotification($article));

            // Queue email
            SendNewsletterEmailJob::dispatch($user, $article);
        }
    }
}
