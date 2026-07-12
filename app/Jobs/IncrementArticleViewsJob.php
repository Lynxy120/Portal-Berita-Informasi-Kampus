<?php

namespace App\Jobs;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class IncrementArticleViewsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public readonly int $articleId) {}

    /**
     * Increment dijalankan di background worker. Menggunakan query builder
     * increment (bukan load model penuh lalu save) supaya menjadi satu
     * UPDATE atomic tanpa race condition antar worker.
     */
    public function handle(): void
    {
        Article::whereKey($this->articleId)->increment('views');
    }
}
