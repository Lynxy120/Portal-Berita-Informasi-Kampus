<?php

use App\Livewire\Admin\Category\Create;
use App\Livewire\Admin\Category\Index;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->category = Category::factory()->create();
});

describe('Category CRUD (Livewire)', function () {
    it('admin can view category index', function () {
        Livewire::actingAs($this->admin)
            ->test(Index::class)
            ->assertStatus(200);
    });

    it('admin can create a category', function () {
        Livewire::actingAs($this->admin)
            ->test(Create::class)
            ->set('name', 'Teknologi')
            ->call('save');

        $this->assertDatabaseHas('categories', [
            'name' => 'Teknologi',
            'slug' => 'teknologi',
        ]);
    });

    it('validates category name is required', function () {
        Livewire::actingAs($this->admin)
            ->test(Create::class)
            ->call('save')
            ->assertHasErrors(['name']);
    });

    it('validates category name uniqueness', function () {
        Category::factory()->create(['name' => 'Olahraga']);

        Livewire::actingAs($this->admin)
            ->test(Create::class)
            ->set('name', 'Olahraga')
            ->call('save')
            ->assertHasErrors(['name']);
    });

    it('auto-generates slug from name', function () {
        Livewire::actingAs($this->admin)
            ->test(Create::class)
            ->set('name', 'Ilmu Komputer')
            ->assertSet('slug', 'ilmu-komputer');
    });

    it('admin can delete a category', function () {
        $category = Category::factory()->create();

        Livewire::actingAs($this->admin)
            ->test(Index::class)
            ->call('delete', $category->id);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    });
});

describe('Tag CRUD (Livewire)', function () {
    it('admin can view tag index', function () {
        Livewire::actingAs($this->admin)
            ->test(App\Livewire\Admin\Tag\Index::class)
            ->assertStatus(200);
    });

    it('admin can create a tag', function () {
        Livewire::actingAs($this->admin)
            ->test(App\Livewire\Admin\Tag\Create::class)
            ->set('name', 'Laravel')
            ->call('save');

        $this->assertDatabaseHas('tags', [
            'name' => 'Laravel',
            'slug' => 'laravel',
        ]);
    });

    it('validates tag name is required', function () {
        Livewire::actingAs($this->admin)
            ->test(App\Livewire\Admin\Tag\Create::class)
            ->call('save')
            ->assertHasErrors(['name']);
    });

    it('validates tag name uniqueness', function () {
        Tag::factory()->create(['name' => 'PHP']);

        Livewire::actingAs($this->admin)
            ->test(App\Livewire\Admin\Tag\Create::class)
            ->set('name', 'PHP')
            ->call('save')
            ->assertHasErrors(['name']);
    });

    it('admin can delete a tag', function () {
        $tag = Tag::factory()->create();

        Livewire::actingAs($this->admin)
            ->test(App\Livewire\Admin\Tag\Index::class)
            ->call('delete', $tag->id);

        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    });
});

describe('Landing Page', function () {
    it('renders the home page', function () {
        $response = $this->get(route('home'));

        $response->assertOk();
    });

    it('shows published articles on home page', function () {
        $editor = User::factory()->editor()->create();
        Article::factory()->published()->create([
            'user_id' => $editor->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
    });

    it('searches articles by title', function () {
        $editor = User::factory()->editor()->create();
        $uniqueTitle = 'UniqueTestArticle'.Str::random(6);
        Article::factory()->published()->create([
            'title' => $uniqueTitle,
            'user_id' => $editor->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->get(route('home', ['search' => $uniqueTitle]));

        $response->assertOk();
    });
});

describe('Dashboard Access Control', function () {
    it('guest is redirected to login', function () {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    });

    it('admin is redirected to admin dashboard', function () {
        $this->actingAs($this->admin);
        $this->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    });

    it('editor is redirected to article index', function () {
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor);
        $this->get(route('dashboard'))
            ->assertRedirect(route('admin.articles.index'));
    });

    it('reader is redirected to home', function () {
        $reader = User::factory()->reader()->create();
        $this->actingAs($reader);
        $this->get(route('dashboard'))
            ->assertRedirect(route('home'));
    });
});

describe('Article Model', function () {
    it('auto-generates slug on creating', function () {
        $article = Article::factory()->create([
            'title' => 'My Great Article',
            'slug' => null,
        ]);

        expect($article->slug)->toBe('my-great-article');
    });

    it('updates slug when title changes', function () {
        $article = Article::factory()->create(['title' => 'Old Title']);
        $article->update(['title' => 'New Title']);

        expect($article->slug)->toBe('new-title');
    });

    it('published scope filters correctly', function () {
        Article::factory()->published()->create([
            'user_id' => $this->admin->id,
            'category_id' => $this->category->id,
        ]);
        Article::factory()->draft()->create([
            'user_id' => $this->admin->id,
            'category_id' => $this->category->id,
        ]);

        expect(Article::published()->count())->toBe(1);
        expect(Article::draft()->count())->toBe(1);
    });

    it('returns excerpt from content when excerpt is null', function () {
        $article = Article::factory()->create([
            'excerpt' => null,
            'content' => '<p>'.str_repeat('Word ', 50).'</p>',
        ]);

        expect($article->excerpt)->not->toBeEmpty();
        expect(strlen($article->excerpt))->toBeLessThanOrEqual(160);
    });

    it('returns thumbnail url or null', function () {
        $article = Article::factory()->create(['thumbnail' => null]);
        expect($article->thumbnail_url)->toBeNull();

        $article2 = Article::factory()->create(['thumbnail' => 'thumbnails/test.jpg']);
        expect($article2->thumbnail_url)->toContain('storage/thumbnails/test.jpg');
    });
});

describe('User Model', function () {
    it('correctly identifies admin role', function () {
        $admin = User::factory()->admin()->create();
        expect($admin->isAdmin())->toBeTrue();
        expect($admin->isEditor())->toBeFalse();
        expect($admin->isReader())->toBeFalse();
    });

    it('correctly identifies editor role', function () {
        $editor = User::factory()->editor()->create();
        expect($editor->isEditor())->toBeTrue();
        expect($editor->isAdmin())->toBeFalse();
    });

    it('correctly identifies reader role', function () {
        $reader = User::factory()->reader()->create();
        expect($reader->isReader())->toBeTrue();
        expect($reader->canManageArticles())->toBeFalse();
    });

    it('admin and editor can manage articles', function () {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        expect($admin->canManageArticles())->toBeTrue();
        expect($editor->canManageArticles())->toBeTrue();
    });

    it('generates initials from name', function () {
        $user = User::factory()->create(['name' => 'John Doe']);
        expect($user->initials())->toBe('JD');
    });

    it('tracks liked articles', function () {
        $reader = User::factory()->reader()->create();
        $article = Article::factory()->published()->create([
            'user_id' => User::factory()->editor()->create()->id,
            'category_id' => $this->category->id,
        ]);

        expect($reader->hasLikedArticle($article))->toBeFalse();

        $reader->likedArticles()->attach($article->id);

        expect($reader->hasLikedArticle($article))->toBeTrue();
    });
});
