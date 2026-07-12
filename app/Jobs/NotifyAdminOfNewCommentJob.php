<?php

namespace App\Jobs;

use App\Models\ArticleComment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NotifyAdminOfNewCommentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public readonly int $commentId) {}

    /**
     * Dijalankan di background worker supaya pengiriman komentar dari
     * Flutter/web tidak menunggu proses notifikasi selesai (async).
     *
     * Catatan: notifikasi e-mail belum diimplementasikan karena belum ada
     * Notification class/mailable di project ini — job ini hanya mencatat
     * log sebagai placeholder yang aman untuk diperluas nanti
     * (mis. Notification::send($admins, new NewCommentPending($comment))).
     */
    public function handle(): void
    {
        $comment = ArticleComment::with('article:id,title')->find($this->commentId);

        if (! $comment) {
            return;
        }

        $adminCount = User::where('role', 'admin')->count();

        Log::info('Komentar baru menunggu moderasi', [
            'comment_id' => $comment->id,
            'article_title' => $comment->article?->title,
            'admin_recipients' => $adminCount,
        ]);
    }
}
