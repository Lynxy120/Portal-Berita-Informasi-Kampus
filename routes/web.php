<?php

use App\Http\Middleware\AdminMiddleware;
use App\Livewire\Admin\Articles\Form;
use App\Livewire\Admin\Articles\Index;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Comments\Index as CommentIndex;
use App\Http\Controllers\Api\ArticleApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CommentApiController;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::post('/toggle-dark-mode', function () {
    session(['dark_mode' => request('dark')]);
    return response()->json(['status' => 'ok']);
})->middleware('auth');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'editor') {
            return redirect()->route('admin.articles.index');
        }

        return view('dashboard', [
            'articleCount'  => Article::query()->count(),
            'categoryCount' => Category::query()->count(),
            'tagCount'      => Tag::query()->count(),
            'commentCount'  => ArticleComment::query()->count(),
        ]);
    })->name('dashboard');
});

Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', Dashboard::class)->name('dashboard');
        Route::get('/comments', CommentIndex::class)->name('comments');

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', \App\Livewire\Admin\Category\Index::class)->name('index');
            Route::get('/create', \App\Livewire\Admin\Category\Create::class)->name('create');
            Route::get('/{category}/edit', \App\Livewire\Admin\Category\Edit::class)->name('edit');
        });

        Route::prefix('tags')->name('tags.')->group(function () {
            Route::get('/', \App\Livewire\Admin\Tag\Index::class)->name('index');
            Route::get('/create', \App\Livewire\Admin\Tag\Create::class)->name('create');
            Route::get('/{tag}/edit', \App\Livewire\Admin\Tag\Edit::class)->name('edit');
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

    Route::prefix('articles')->name('articles.')->group(function () {
        Route::get('/', [ArticleApiController::class, 'index'])->name('index');
        Route::get('/featured', [ArticleApiController::class, 'featured'])->name('featured');
        Route::get('/{slug}', [ArticleApiController::class, 'show'])->name('show');
        Route::get('/{articleId}/comments', [CommentApiController::class, 'index'])->name('comments.index');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me'])->name('me');
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');

        Route::post('/articles/{articleId}/comments', [CommentApiController::class, 'store'])->name('comments.store');
    });
});


/*
|--------------------------------------------------------------------------
| 6. STARTER KIT CORE SETTINGS
|--------------------------------------------------------------------------
*/
// Memuat routing bawaan untuk manajemen profil dan keamanan akun pengguna
require __DIR__ . '/settings.php';
