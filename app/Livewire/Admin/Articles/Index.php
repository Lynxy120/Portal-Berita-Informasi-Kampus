<?php

namespace App\Livewire\Admin\Articles;

use App\Events\NewsPublishedUpdate;
use App\Models\Article;
use App\Models\NewsletterSubscriber;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public $status = '';

    public $perPage = 10;

    protected $queryString = ['search', 'status', 'perPage'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function delete($articleId)
    {
        $article = Article::findOrFail($articleId);

        // Authorization: editor can only delete own articles, admin can delete any
        if (auth()->user()->role === 'editor' && $article->user_id !== auth()->id()) {
            abort(403, 'You can only delete your own articles.');
        }

        // Delete thumbnail if exists
        if ($article->thumbnail && \Storage::disk('public')->exists($article->thumbnail)) {
            \Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        session()->flash('message', 'Artikel berhasil dihapus.');
        $this->dispatch('refresh');
    }

    public function changeStatus($articleId, $status)
    {
        $article = Article::findOrFail($articleId);

        // Authorization: editor can only change own articles, admin can change any
        if (auth()->user()->role === 'editor' && $article->user_id !== auth()->id()) {
            abort(403, 'You can only change your own articles.');
        }

        $wasPublished = $article->status === 'published';
        $article->status = $status;
        if ($status === 'published' && empty($article->published_at)) {
            $article->published_at = now();
        }
        $article->save();

        if ($status === 'published' && ! $wasPublished) {
            NewsPublishedUpdate::dispatch($article);
        }

        session()->flash('message', 'Status artikel berhasil diperbarui.');
        $this->dispatch('refresh');
    }

    public function render()
    {
        $totalFollowers = NewsletterSubscriber::count();

        $query = Article::with(['user', 'category', 'tags'])
            ->withCount('likes');

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('content', 'like', '%'.$this->search.'%');
            });
        }

        // Filter status
        if ($this->status) {
            $query->where('status', $this->status);
        }

        // Authorization: editor can only see own articles, admin sees all
        if (auth()->user()->role === 'editor') {
            $query->where('user_id', auth()->id());
        }

        $articles = $query->latest()->paginate($this->perPage);

        return view('livewire.admin.articles.index', [
            'articles' => $articles,
            'totalFollowers' => $totalFollowers,
        ])->layout('layouts.app');
    }
}
