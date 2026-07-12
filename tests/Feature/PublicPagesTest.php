<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->category = Category::factory()->create();
    $this->editor = User::factory()->editor()->create();
    $this->article = Article::factory()->published()->create([
        'user_id' => $this->editor->id,
        'category_id' => $this->category->id,
    ]);
});

describe('Dark Mode Toggle on Welcome Page', function () {
    it('includes dark mode init script', function () {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee("localStorage.getItem('dark-mode')", false)
            ->assertSee("document.documentElement.classList.add('dark')", false);
    });

    it('includes dark mode toggle button', function () {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Toggle dark mode', false)
            ->assertSee("localStorage.setItem('dark-mode'", false);
    });

    it('has dark mode CSS classes on body', function () {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('dark:bg-zinc-950', false)
            ->assertSee('dark:text-zinc-50', false);
    });
});

describe('Dark Mode Toggle on Article Detail Page', function () {
    it('includes dark mode init script', function () {
        $response = $this->get(route('articles.show', $this->article->slug));

        $response->assertOk()
            ->assertSee("localStorage.getItem('dark-mode')", false)
            ->assertSee("document.documentElement.classList.add('dark')", false);
    });

    it('includes dark mode toggle button', function () {
        $response = $this->get(route('articles.show', $this->article->slug));

        $response->assertOk()
            ->assertSee('Toggle dark mode', false)
            ->assertSee("localStorage.setItem('dark-mode'", false);
    });

    it('has dark mode CSS classes on body', function () {
        $response = $this->get(route('articles.show', $this->article->slug));

        $response->assertOk()
            ->assertSee('dark:bg-zinc-950', false)
            ->assertSee('dark:text-zinc-100', false);
    });

    it('persists theme via localStorage', function () {
        $response = $this->get(route('articles.show', $this->article->slug));

        $response->assertOk()
            ->assertSee("localStorage.getItem('dark-mode')", false)
            ->assertSee("localStorage.setItem('dark-mode'", false);
    });
});

describe('Profile Navigation on Welcome Page', function () {
    it('shows profile dropdown for authenticated reader', function () {
        $reader = User::factory()->reader()->create();

        $response = $this->actingAs($reader)->get(route('home'));

        $response->assertOk()
            ->assertSee('Profil Saya', false)
            ->assertSee(route('profile'), false)
            ->assertSee('Keluar', false);
    });

    it('shows profile dropdown with dashboard link for admin', function () {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('home'));

        $response->assertOk()
            ->assertSee('Profil Saya', false)
            ->assertSee('Dashboard', false)
            ->assertSee(route('dashboard'), false);
    });

    it('shows profile dropdown with dashboard link for editor', function () {
        $response = $this->actingAs($this->editor)->get(route('home'));

        $response->assertOk()
            ->assertSee('Profil Saya', false)
            ->assertSee('Dashboard', false);
    });

    it('shows login button for guests', function () {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Sign In', false)
            ->assertDontSee('Profil Saya', false);
    });

    it('has Alpine.js dropdown toggle', function () {
        $reader = User::factory()->reader()->create();

        $response = $this->actingAs($reader)->get(route('home'));

        $response->assertOk()
            ->assertSee('x-data="{ open: false }"', false)
            ->assertSee('x-on:click="open = !open"', false)
            ->assertSee('x-on:click.away="open = false"', false);
    });
});

describe('Profile Navigation on Article Detail Page', function () {
    it('shows profile dropdown for authenticated reader', function () {
        $reader = User::factory()->reader()->create();

        $response = $this->actingAs($reader)->get(route('articles.show', $this->article->slug));

        $response->assertOk()
            ->assertSee('Profil Saya', false)
            ->assertSee(route('profile'), false)
            ->assertSee('Keluar', false);
    });

    it('shows profile dropdown with dashboard link for admin', function () {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('articles.show', $this->article->slug));

        $response->assertOk()
            ->assertSee('Profil Saya', false)
            ->assertSee('Dashboard', false);
    });

    it('shows login button for guests', function () {
        $response = $this->get(route('articles.show', $this->article->slug));

        $response->assertOk()
            ->assertSee('Sign In', false)
            ->assertDontSee('Profil Saya', false);
    });

    it('has Alpine.js dropdown toggle', function () {
        $reader = User::factory()->reader()->create();

        $response = $this->actingAs($reader)->get(route('articles.show', $this->article->slug));

        $response->assertOk()
            ->assertSee('x-data="{ open: false }"', false)
            ->assertSee('x-on:click="open = !open"', false);
    });
});
