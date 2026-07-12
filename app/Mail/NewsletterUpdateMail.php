<?php

namespace App\Mail;

use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Article $article,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Artikel Baru: {$this->article->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.newsletter.update',
            with: [
                'userName' => $this->user->name,
                'articleTitle' => $this->article->title,
                'articleExcerpt' => $this->article->excerpt,
                'articleUrl' => route('articles.show', $this->article->slug),
            ],
        );
    }
}
