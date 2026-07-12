<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleLike;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LikeApiController extends Controller
{
    public function toggle(Request $request, int $id): JsonResponse
    {
        $article = Article::where('id', $id)->where('status', 'published')->first();

        if (! $article) {
            return response()->json([
                'status' => 'error',
                'message' => 'Artikel tidak ditemukan atau belum diterbitkan.',
            ], 404);
        }

        $user = $request->user();
        $existing = ArticleLike::where('article_id', $id)->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            ArticleLike::create([
                'article_id' => $id,
                'user_id' => $user->id,
            ]);
            $liked = true;
        }

        return response()->json([
            'status' => 'success',
            'message' => $liked ? 'Artikel berhasil disukai.' : 'Batal menyukai artikel.',
            'data' => [
                'liked' => $liked,
                'likes_count' => $article->likes()->count(),
            ],
        ]);
    }
}
