<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleComment;
use Illuminate\Http\Request;

class CommentApiController extends Controller
{
    public function index(int $articleId)
    {
        $comments = ArticleComment::with('user')
            ->where('article_id', $articleId)
            ->where('is_approved', 1)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn ($comm) => [
                'id' => $comm->id,
                'content' => $comm->content,
                'created_at' => $comm->created_at->diffForHumans(),
                'user' => [
                    'name' => $comm->user->name,
                    'avatar' => $comm->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($comm->user->name),
                ],
            ]);

        return response()->json([
            'status' => 'success',
            'data' => $comments,
        ], 200);
    }

    public function store(Request $request, int $articleId)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $article = Article::where('id', $articleId)->where('status', 'published')->first();
        if (! $article) {
            return response()->json([
                'status' => 'error',
                'message' => 'Target artikel tidak valid atau sudah dihapus.',
            ], 404);
        }

        $comment = ArticleComment::create([
            'article_id' => $articleId,
            'user_id' => $request->user()->id,
            'content' => $request->content,
            'is_approved' => 0,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Komentar Anda berhasil dikirim dan menunggu moderasi admin.',
            'data' => [
                'id' => $comment->id,
                'content' => $comment->content,
                'is_approved' => false,
            ],
        ], 201);
    }
}
