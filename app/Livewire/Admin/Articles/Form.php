<?php

namespace App\Livewire\Admin\Articles;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public Article $article;

    public $title = '';
    public $slug = '';
    public $category_id = '';
    public $content = '';
    public $excerpt = '';
    public $thumbnail = null; // for upload
    public $currentThumbnail = null; // to display existing
    public $status = 'draft';
    public $is_featured = false;
    public $music_track_id = null;
    public $tagsInput = ''; // comma separated string

    public $isEdit = false;

    protected $rules = [
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:articles,slug',
        'category_id' => 'required|exists:categories,id',
        'content' => 'required|string',
        'excerpt' => 'nullable|string|max:500',
        'thumbnail' => 'nullable|image|max:2048', // 2MB max
        'status' => 'required|in:draft,published,archived',
        'is_featured' => 'boolean',
        'music_track_id' => 'nullable|exists:music_tracks,id',
        'tagsInput' => 'nullable|string',
    ];

    public function mount($article = null)
    {
        if ($article) {
            $this->article = $article;
            $this->isEdit = true;
            $this->title = $article->title;
            $this->slug = $article->slug;
            $this->category_id = $article->category_id;
            $this->content = $article->content;
            $this->excerpt = $article->excerpt;
            $this->status = $article->status;
            $this->is_featured = (bool) $article->is_featured;
            $this->music_track_id = $article->music_track_id;
            $this->currentThumbnail = $article->thumbnail;

            // Load tags
            $this->tagsInput = $article->tags->pluck('name')->implode(', ');
        } else {
            $this->article = new Article();
            $this->isEdit = false;
        }
    }

    public function updatedTitle()
    {
        if (!$this->isEdit || empty($this->slug)) {
            $this->slug = Str::slug($this->title);
        }
    }

    public function updatedSlug()
    {
        $this->slug = Str::slug($this->slug);
    }

    public function updatedContent($value)
    {
        $this->validateOnly('content');
    }

    public function save()
    {
        $this->validate();

        // Handle thumbnail upload
        $thumbnailPath = $this->currentThumbnail;
        if ($this->thumbnail) {
            // Delete old if exists
            if ($this->currentThumbnail && Storage::disk('public')->exists($this->currentThumbnail)) {
                Storage::disk('public')->delete($this->currentThumbnail);
            }
            $thumbnailPath = $this->thumbnail->store('thumbnails', 'public');
        }

        // Prepare data
        $data = [
            'user_id' => auth()->id(),
            'title' => $this->title,
            'slug' => $this->slug ?: Str::slug($this->title),
            'category_id' => $this->category_id,
            'content' => $this->content,
            'excerpt' => $this->excerpt,
            'thumbnail' => $thumbnailPath,
            'status' => $this->status,
            'is_featured' => $this->is_featured,
            'music_track_id' => $this->music_track_id,
        ];

        if ($this->status === 'published' && empty($this->article->published_at)) {
            $data['published_at'] = now();
        }

        // For new article or update
        if ($this->isEdit) {
            // Authorization: editor can only edit own articles
            if (auth()->user()->role === 'editor' && $this->article->user_id !== auth()->id()) {
                abort(403, 'You can only edit your own articles.');
            }
            $this->article->update($data);
            $article = $this->article;
        } else {
            $article = Article::create($data);
        }

        // Sync tags
        $this->syncTags($article);

        session()->flash('message', $this->isEdit ? 'Artikel berhasil diperbarui.' : 'Artikel berhasil dibuat.');

        return redirect()->route('admin.articles.index');
    }

    protected function syncTags(Article $article)
    {
        $tagNames = array_map('trim', explode(',', $this->tagsInput));
        $tagNames = array_filter($tagNames); // remove empty

        $tagIds = [];
        foreach ($tagNames as $name) {
            // Generate slug
            $slug = Str::slug($name);
            // Find or create
            $tag = Tag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
            $tagIds[] = $tag->id;
        }

        $article->tags()->sync($tagIds);
    }

    public function render()
    {
        $categories = Category::orderBy('name')->get();
        $musicTracks = \App\Models\MusicTrack::orderBy('title')->get();

        // Set agar menggunakan layout template bawaan starter kit
        return view('livewire.admin.articles.form', [
            'categories' => $categories,
            'musicTracks' => $musicTracks,
        ])->layout('layouts.app');
    }
}
