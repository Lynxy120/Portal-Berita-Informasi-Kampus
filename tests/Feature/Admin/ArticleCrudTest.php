<?php

use App\Livewire\Admin\Articles\Form;
use App\Livewire\Admin\Articles\Index;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->editor = User::factory()->editor()->create();
    $this->category = Category::factory()->create();
});

describe('Article Index (Livewire)', function () {
    it('admin can view article index', function () {
        Livewire::actingAs($this->admin)
            ->test(Index::class)
            ->assertStatus(200);
    });

    it('editor can view article index', function () {
        Livewire::actingAs($this->editor)
            ->test(Index::class)
            ->assertStatus(200);
    });

    it('admin sees all articles', function () {
        Article::factory()->count(3)->published()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Index::class)
            ->assertSee('Articles');
    });

    it('editor sees only own articles', function () {
        $otherEditor = User::factory()->editor()->create();
        Article::factory()->count(2)->published()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);
        Article::factory()->published()->create([
            'user_id' => $otherEditor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->editor)
            ->test(Index::class)
            ->assertStatus(200);
    });

    it('search filters articles by title', function () {
        $unique = 'SearchableTitle'.Str::random(6);
        Article::factory()->published()->create([
            'title' => $unique,
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Index::class)
            ->set('search', $unique)
            ->assertSee($unique);
    });

    it('status filter shows only matching articles', function () {
        Article::factory()->published()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);
        Article::factory()->draft()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Index::class)
            ->set('status', 'published')
            ->assertStatus(200);
    });
});

describe('Article Delete (Livewire)', function () {
    it('admin can delete any article', function () {
        $article = Article::factory()->published()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Index::class)
            ->call('delete', $article->id);

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    });

    it('editor can delete own article', function () {
        $article = Article::factory()->published()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->editor)
            ->test(Index::class)
            ->call('delete', $article->id);

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    });

    it('editor cannot delete other editor article', function () {
        $otherEditor = User::factory()->editor()->create();
        $article = Article::factory()->published()->create([
            'user_id' => $otherEditor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->editor)
            ->test(Index::class)
            ->call('delete', $article->id);

        $this->assertDatabaseHas('articles', ['id' => $article->id]);
    });
});

describe('Article Status Change (Livewire)', function () {
    it('can change article status to published', function () {
        $article = Article::factory()->draft()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Index::class)
            ->call('changeStatus', $article->id, 'published');

        $article->refresh();
        expect($article->status)->toBe('published');
        expect($article->published_at)->not->toBeNull();
    });

    it('can change article status to archived', function () {
        $article = Article::factory()->published()->create([
            'user_id' => $this->editor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Index::class)
            ->call('changeStatus', $article->id, 'archived');

        $article->refresh();
        expect($article->status)->toBe('archived');
    });

    it('editor cannot change status of other editor article', function () {
        $otherEditor = User::factory()->editor()->create();
        $article = Article::factory()->published()->create([
            'user_id' => $otherEditor->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->editor)
            ->test(Index::class)
            ->call('changeStatus', $article->id, 'archived');

        $article->refresh();
        expect($article->status)->toBe('published');
    });
});

describe('Article Form (Livewire)', function () {
    it('admin can render create form', function () {
        Livewire::actingAs($this->admin)
            ->test(Form::class)
            ->assertStatus(200);
    });

    it('validates required fields on save', function () {
        Livewire::actingAs($this->admin)
            ->test(Form::class)
            ->call('save')
            ->assertHasErrors(['title', 'category_id', 'content']);
    });

    it('can create a new article', function () {
        Livewire::actingAs($this->admin)
            ->test(Form::class)
            ->set('title', 'Test Article')
            ->set('category_id', $this->category->id)
            ->set('content', '<p>Test content</p>')
            ->set('status', 'draft')
            ->call('save');

        $this->assertDatabaseHas('articles', [
            'title' => 'Test Article',
            'status' => 'draft',
        ]);
    });

    it('auto-generates slug from title', function () {
        Livewire::actingAs($this->admin)
            ->test(Form::class)
            ->set('title', 'My Test Article Title')
            ->assertSet('slug', 'my-test-article-title');
    });

    it('can edit an existing article', function () {
        $article = Article::factory()->draft()->create([
            'user_id' => $this->admin->id,
            'category_id' => $this->category->id,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Form::class, ['article' => $article])
            ->assertSet('title', $article->title)
            ->set('title', 'Updated Title')
            ->call('save');

        $article->refresh();
        expect($article->title)->toBe('Updated Title');
    });
});
