<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\PageView;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $article = Article::with(['user', 'category', 'tags', 'musicTrack', 'comments' => function ($query) {
            $query->where('is_approved', 1)->with('user')->latest();
        }])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $article->increment('views');

        PageView::create([
            'article_id' => $article->id,
            'user_id' => auth()->id(),
            'ip_address' => $request->ip(),
        ]);

        return view('articles.show', compact('article'));
    }

    public function storeComment(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'content' => 'required|string|min:3|max:1000',
        ]);

        ArticleComment::create([
            'article_id' => $id,
            'user_id' => auth()->id(),
            'content' => $request->content,
            'is_approved' => 0,
        ]);

        return back()->with('status', 'Komentar Anda telah dikirim! Menunggu moderasi oleh Admin sebelum ditayangkan.');
    }
}
