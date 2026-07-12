<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly ArticleService $articles) {}

    public function __invoke(Request $request): View
    {
        $featuredArticles = $this->articles->listFeatured();

        $articles = $this->articles->listForHomepage(
            search: $request->string('search')->value() ?: null,
            categoryId: $request->integer('category') ?: null,
            tagSlug: $request->string('tag')->value() ?: null,
        );

        return view('welcome', [
            'featuredArticles' => $featuredArticles,
            'articles' => $articles,
            'categories' => $this->articles->cachedCategoriesWithPublishedCount(),
            'tags' => $this->articles->cachedPopularTags(),
        ]);
    }
}
