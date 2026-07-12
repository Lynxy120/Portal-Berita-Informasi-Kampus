<?php

namespace App\Livewire\Article;

use App\Models\NewsletterSubscriber;
use Livewire\Component;

class SubscribeButton extends Component
{
    public int $categoryId;

    public bool $isSubscribed = false;

    public int $subscribersCount = 0;

    public function mount(int $categoryId): void
    {
        $this->categoryId = $categoryId;
        $this->updateCount();

        if (auth()->check()) {
            $this->isSubscribed = NewsletterSubscriber::isSubscribed(auth()->user());
        }
    }

    public function toggle(): void
    {
        if (! auth()->check()) {
            $this->dispatch('show-auth-modal');

            return;
        }

        $this->isSubscribed = NewsletterSubscriber::toggle(auth()->user());
        $this->updateCount();
    }

    private function updateCount(): void
    {
        $this->subscribersCount = NewsletterSubscriber::count();
    }

    public function render()
    {
        return view('livewire.article.subscribe-button');
    }
}
