<?php

namespace App\Providers;

use App\Events\NewsPublishedUpdate;
use App\Listeners\SendNewsletterNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        NewsPublishedUpdate::class => [
            SendNewsletterNotification::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();
    }
}
