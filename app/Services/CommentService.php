<?php

namespace App\Services;

use App\Jobs\NotifyAdminOfNewCommentJob;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class CommentService
{
    /**
     * Query panel admin dengan eager loading user & article agar tidak N+1
     * saat blade menampilkan nama komentator dan judul artikel per baris.
     */
    public function adminQuery(string $statusFilter, ?string $search): Builder
    {
        $query = ArticleComment::query()->with(['user:id,name,avatar', 'article:id,title,slug']);

        if ($statusFilter === 'pending') {
            $query->pending();
        } elseif ($statusFilter === 'approved') {
            $query->approved();
        }

        if (filled($search)) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('content', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
            });
        }

        return $query->latest();
    }

    public function paginateForAdmin(string $statusFilter, ?string $search, int $perPage = 10): LengthAwarePaginator
    {
        return $this->adminQuery($statusFilter, $search)->paginate($perPage);
    }

    /**
     * @return array{pending: int, approved: int}
     */
    public function counts(): array
    {
        return [
            'pending' => ArticleComment::pending()->count(),
            'approved' => ArticleComment::approved()->count(),
        ];
    }

    public function idsMatchingFilter(string $statusFilter): array
    {
        return $this->adminQuery($statusFilter, null)->pluck('id')->map(fn ($id) => (string) $id)->all();
    }

    public function approve(int $id): ArticleComment
    {
        $comment = ArticleComment::findOrFail($id);
        $comment->update(['is_approved' => true]);

        return $comment;
    }

    public function reject(int $id): ArticleComment
    {
        $comment = ArticleComment::findOrFail($id);
        $comment->delete();

        return $comment;
    }

    public function bulkApprove(array $ids): int
    {
        return ArticleComment::whereIn('id', $ids)->update(['is_approved' => true]);
    }

    public function bulkReject(array $ids): int
    {
        return ArticleComment::whereIn('id', $ids)->delete();
    }

    /**
     * Simpan komentar baru berstatus pending, lalu kirim notifikasi ke admin
     * secara asinkron lewat queue agar request pembaca tidak menunggu proses
     * pengiriman notifikasi.
     */
    public function submit(Article $article, User $author, string $content): ArticleComment
    {
        $comment = ArticleComment::create([
            'article_id' => $article->id,
            'user_id' => $author->id,
            'content' => $content,
            'is_approved' => false,
        ]);

        NotifyAdminOfNewCommentJob::dispatch($comment->id);

        return $comment;
    }
}
