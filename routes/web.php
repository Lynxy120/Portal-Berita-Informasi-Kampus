<?php

use App\Http\Controllers\Api\ArticleApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CommentApiController;
use App\Http\Controllers\Api\LikeApiController;
use App\Http\Controllers\Api\NewsletterApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Middleware\AdminMiddleware;
use App\Livewire\Admin\Articles\Form;
use App\Livewire\Admin\Articles\Index;
use App\Livewire\Admin\Category\Create;
use App\Livewire\Admin\Category\Edit;
use App\Livewire\Admin\Comments\Index as CommentIndex;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Profile\Index as ProfileIndex;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $search = request('search');
    $categoryId = request('category');
    $tagSlug = request('tag');

    $featuredArticles = Article::with(['category', 'user'])
        ->where('status', 'published')
        ->where('is_featured', true)
        ->latest('published_at')
        ->take(3)
        ->get();

    $query = Article::with(['category', 'user', 'tags', 'musicTrack'])
        ->where('status', 'published');

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%");
        });
    }

    if ($categoryId) {
        $query->where('category_id', $categoryId);
    }

    if ($tagSlug) {
        $query->whereHas('tags', function ($q) use ($tagSlug) {
            $q->where('slug', $tagSlug);
        });
    }

    $articles = $query->latest('published_at')->paginate(9)->withQueryString();

    $categories = Category::withCount(['articles' => function ($q) {
        $q->where('status', 'published');
    }])->get();

    $tags = Tag::has('articles')->take(12)->get();

    return view('welcome', compact('featuredArticles', 'articles', 'categories', 'tags'));
})->name('home');

Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'editor') {
            return redirect()->route('admin.articles.index');
        }

        return redirect()->route('home')->with('status', 'Selamat datang kembali, '.$user->name);
    })->name('dashboard');

    Route::get('/profile', ProfileIndex::class)->name('profile');
});

Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', Dashboard::class)->name('dashboard');
        Route::get('/comments', CommentIndex::class)->name('comments');

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', App\Livewire\Admin\Category\Index::class)->name('index');
            Route::get('/create', Create::class)->name('create');
            Route::get('/{category}/edit', Edit::class)->name('edit');
        });

        Route::prefix('tags')->name('tags.')->group(function () {
            Route::get('/', App\Livewire\Admin\Tag\Index::class)->name('index');
            Route::get('/create', App\Livewire\Admin\Tag\Create::class)->name('create');
            Route::get('/{tag}/edit', App\Livewire\Admin\Tag\Edit::class)->name('edit');
        });
    });

Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::prefix('articles')->name('articles.')->group(function () {
            Route::get('/', Index::class)->name('index');
            Route::get('/create', Form::class)->name('create');
            Route::get('/{article}/edit', Form::class)->name('edit');
        });
    });

Route::prefix('api')->name('api.')->group(function () {

    Route::post('/login', [AuthApiController::class, 'login'])->name('login');

    Route::post('/auth/google', [GoogleAuthController::class, 'handleFlutterGoogle'])->name('auth.google.mobile');

    Route::prefix('articles')->name('articles.')->group(function () {
        Route::get('/', [ArticleApiController::class, 'index'])->name('index');
        Route::get('/featured', [ArticleApiController::class, 'featured'])->name('featured');
        Route::get('/{slug}', [ArticleApiController::class, 'show'])->name('show');
        Route::get('/{articleId}/comments', [CommentApiController::class, 'index'])->name('comments.index');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me'])->name('me');
        Route::get('/user/profile', [UserApiController::class, 'profile'])->name('user.profile');
        Route::put('/user/notifications/read-all', [UserApiController::class, 'markAllNotificationsRead'])->name('user.notifications.read-all');
        Route::put('/user/notifications/{id}/read', [UserApiController::class, 'markNotificationRead'])->name('user.notifications.read');
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');
        Route::post('/articles/{id}/like', [LikeApiController::class, 'toggle'])->name('articles.like');
        Route::post('/articles/{articleId}/comments', [CommentApiController::class, 'store'])->name('comments.store');
        Route::post('/newsletter/subscribe', [NewsletterApiController::class, 'subscribe'])->name('newsletter.subscribe');
    });
});

// Rute Detail Artikel (Menggunakan Slug)
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Rute Kirim Komentar (Proteksi Auth)
Route::post('/articles/{id}/comments', [ArticleController::class, 'storeComment'])
    ->middleware('auth')
    ->name('articles.comments.store');

require __DIR__.'/settings.php';
