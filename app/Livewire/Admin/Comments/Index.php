<?php

namespace App\Livewire\Admin\Comments;

use App\Models\ArticleComment;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = 'pending'; // Options: 'all', 'pending', 'approved'

    public array $selectedComments = []; // Untuk bulk actions

    public bool $selectAll = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'pending'],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
        $this->selectedComments = [];
        $this->selectAll = false;
    }

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedComments = ArticleComment::where(function ($query) {
                if ($this->statusFilter !== 'all') {
                    $query->where('is_approved', $this->statusFilter === 'approved' ? 1 : 0);
                }
            })
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->toArray();
        } else {
            $this->selectedComments = [];
        }
    }

    /**
     * Meloloskan/Menyetujui Komentar tunggal agar tayang di Flutter
     */
    public function approveComment(int $id): void
    {
        $comment = ArticleComment::findOrFail($id);
        $comment->update(['is_approved' => 1]);

        session()->flash('message', "Komentar dari {$comment->user->name} berhasil disetujui.");
    }

    /**
     * Menolak/Menghapus Komentar tunggal dari database
     */
    public function rejectComment(int $id): void
    {
        $comment = ArticleComment::findOrFail($id);
        $name = $comment->user->name;
        $comment->delete();

        session()->flash('message', "Komentar dari {$name} telah ditolak & dihapus.");
    }

    /**
     * Setujui massal untuk item yang dicentang
     */
    public function bulkApprove(): void
    {
        if (empty($this->selectedComments)) {
            return;
        }

        ArticleComment::whereIn('id', $this->selectedComments)->update(['is_approved' => 1]);

        session()->flash('message', count($this->selectedComments).' komentar berhasil disetujui massal.');
        $this->resetAction();
    }

    /**
     * Hapus massal untuk item yang dicentang
     */
    public function bulkReject(): void
    {
        if (empty($this->selectedComments)) {
            return;
        }

        ArticleComment::whereIn('id', $this->selectedComments)->delete();

        session()->flash('message', count($this->selectedComments).' komentar berhasil dihapus massal.');
        $this->resetAction();
    }

    private function resetAction(): void
    {
        $this->selectedComments = [];
        $this->selectAll = false;
    }

    public function render()
    {
        $query = ArticleComment::with(['user', 'article']);

        // Filter Status
        if ($this->statusFilter === 'pending') {
            $query->where('is_approved', 0);
        } elseif ($this->statusFilter === 'approved') {
            $query->where('is_approved', 1);
        }

        // Filter Pencarian Teks (Berdasarkan Isi atau Nama Komentator)
        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('content', 'like', '%'.$this->search.'%')
                    ->orWhereHas('user', function ($userQuery) {
                        $userQuery->where('name', 'like', '%'.$this->search.'%');
                    });
            });
        }

        $comments = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.admin.comments.index', [
            'comments' => $comments,
            'pendingCount' => ArticleComment::where('is_approved', 0)->count(),
            'approvedCount' => ArticleComment::where('is_approved', 1)->count(),
        ])->layout('layouts.app');
    }
}
