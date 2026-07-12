<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewsPublishedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Article $article,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $title = $this->article->title;
        $url = route('articles.show', $this->article->slug);

        return (new MailMessage)
            ->subject(" artikel Baru: {$title}")
            ->line("Artikel baru \"{$title}\" telah diterbitkan di Campus News Portal.")
            ->action('Baca Sekarang', $url)
            ->line('Terima kasih telah berlangganan newsletter kami!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'title' => $this->article->title,
            'slug' => $this->article->slug,
            'message' => "Artikel baru \"{$this->article->title}\" telah diterbitkan.",
            'url' => route('articles.show', $this->article->slug),
        ];
    }
}
