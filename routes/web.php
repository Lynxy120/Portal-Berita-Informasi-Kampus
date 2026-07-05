<?php

use App\Http\Middleware\AdminMiddleware;
use App\Livewire\Admin\Articles\Form;
use App\Livewire\Admin\Articles\Index;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Comments\Index as CommentIndex;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Route;

// Halaman Utama Publik Website
Route::view('/', 'welcome')->name('home');

// Handler Sinkronisasi Fitur Tema (Light / Dark Mode)
Route::post('/toggle-dark-mode', function () {
    session(['dark_mode' => request('dark')]);
    return response()->json(['status' => 'ok']);
})->middleware('auth');

/**
 * ==========================================
 * GENERAL AUTHENTICATED ROUTES
 * ==========================================
 */
Route::middleware(['auth', 'verified'])->group(function () {

    /**
     * SMART REDIRECT HUB:
     * Mengalihkan user secara otomatis ke panel yang sesuai dengan role mereka
     * saat pertama kali login atau mengakses /dashboard bawaan.
     */
    Route::get('/dashboard', function () {
        $user = auth()->user();

        // Jika Admin, arahkan ke Dashboard Analitik Kompleks Phase 5
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Jika Editor, arahkan ke halaman manajemen artikel mereka
        if ($user->role === 'editor') {
            return redirect()->route('admin.articles.index');
        }

        // Fallback jika ada pengguna umum/mahasiswa yang tidak sengaja mengakses panel web
        return view('dashboard', [
            'articleCount' => Article::query()->count(),
            'categoryCount' => Category::query()->count(),
            'tagCount' => Tag::query()->count(),
            'commentCount' => ArticleComment::query()->count(),
        ]);
    })->name('dashboard');
});

/**
 * ==========================================
 * FULL ADMIN COMPLEX PANEL (PHASE 5 INTEGRATED)
 * ==========================================
 */
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {

    // 1. Core Analytics Dashboard Component (Phase 5)
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // 2. Real-time Comment Moderation Center (Phase 5)
    Route::get('/comments', CommentIndex::class)->name('comments');

    // 3. Category Management
    Route::get('/categories', \App\Livewire\Admin\Category\Index::class)->name('categories.index');
    Route::get('/categories/create', \App\Livewire\Admin\Category\Create::class)->name('categories.create');
    Route::get('/categories/{category}/edit', \App\Livewire\Admin\Category\Edit::class)->name('categories.edit');

    // 4. Tag Management
    Route::get('/tags', \App\Livewire\Admin\Tag\Index::class)->name('tags.index');
    Route::get('/tags/create', \App\Livewire\Admin\Tag\Create::class)->name('tags.create');
    Route::get('/tags/{tag}/edit', \App\Livewire\Admin\Tag\Edit::class)->name('tags.edit');
});

/**
 * ==========================================
 * SHARED PANEL FOR EDITORS & ADMINS
 * ==========================================
 */
Route::middleware(['auth', 'role:admin,editor'])->prefix('admin')->group(function () {
    Route::get('/articles', Index::class)->name('admin.articles.index');
    Route::get('/articles/create', Form::class)->name('admin.articles.create');
    Route::get('/articles/{article}/edit', Form::class)->name('admin.articles.edit');
});

// Load Pengaturan Profil Bautan Starter Kit
require __DIR__ . '/settings.php';
