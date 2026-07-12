<?php

namespace App\Livewire\Article;

use App\Models\Article;
use App\Models\ArticleLike;
use Livewire\Component;

class LikeButton extends Component
{
    public int $articleId;

    public bool $isLiked = false;

    public int $likesCount = 0;

    public function mount(int $articleId): void
    {
        $this->articleId = $articleId;
        $this->likesCount = Article::find($articleId)?->likes()->count() ?? 0;

        if (auth()->check()) {
            $this->isLiked = auth()->user()->hasLikedArticle(Article::find($articleId));
        }
    }

    public function toggle(): void
    {
        if (! auth()->check()) {
            $this->dispatch('show-auth-modal');

            return;
        }

        $user = auth()->user();
        $article = Article::findOrFail($this->articleId);

        $existing = ArticleLike::where('article_id', $this->articleId)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->isLiked = false;
        } else {
            ArticleLike::create([
                'article_id' => $this->articleId,
                'user_id' => $user->id,
            ]);
            $this->isLiked = true;
        }

        $this->likesCount = $article->likes()->count();
    }

    public function render()
    {
        return view('livewire.article.like-button');
    }
}
