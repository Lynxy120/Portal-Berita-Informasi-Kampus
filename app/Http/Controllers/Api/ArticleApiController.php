<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Models\PageView;
use Illuminate\Http\Request;

class ArticleApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['category', 'user', 'tags', 'musicTrack'])
            ->where('status', 'published');

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('content', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $articles = $query->orderBy('published_at', 'desc')->paginate(10);

        return ArticleResource::collection($articles)->additional([
            'status' => 'success',
            'message' => 'Berhasil memuat daftar artikel.',
        ]);
    }

    public function featured()
    {
        $articles = Article::with(['category', 'user', 'tags', 'musicTrack'])
            ->where('status', 'published')
            ->where('is_featured', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return ArticleResource::collection($articles)->additional([
            'status' => 'success',
        ]);
    }

    public function show(Request $request, string $slug)
    {
        $article = Article::with(['category', 'user', 'tags', 'musicTrack'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if (! $article) {
            return response()->json([
                'status' => 'error',
                'message' => 'Artikel tidak ditemukan atau belum diterbitkan.',
            ], 404);
        }

        // Naikkan hitungan view pembaca secara aman
        $article->increment('views');

        PageView::create([
            'article_id' => $article->id,
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
        ]);

        return (new ArticleResource($article))->additional([
            'status' => 'success',
            'message' => 'Detail artikel berhasil dimuat.',
        ]);
    }
}
