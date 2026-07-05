<div class="p-6 min-h-screen bg-slate-50 dark:bg-zinc-950 transition-colors duration-300 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">Moderasi Komentar</h1>
        <p class="text-sm text-slate-500 dark:text-zinc-400">Setujui atau tolak komentar masuk dari aplikasi mobile
            Flutter mahasiswa.</p>
    </div>

    @if (session()->has('message'))
        <div
            class="p-4 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/30 text-sm rounded-lg shadow-xs">
            ✨ {{ session('message') }}
        </div>
    @endif

    <div
        class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white dark:bg-zinc-900 p-4 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs">
        <div class="flex items-center space-x-1 p-1 bg-slate-100 dark:bg-zinc-800 rounded-lg self-start">
            <button type="button" wire:click="$set('statusFilter', 'pending')"
                class="px-3 py-1.5 text-xs font-bold rounded-md transition-all flex items-center space-x-2 {{ $statusFilter === 'pending' ? 'bg-white dark:bg-zinc-700 text-amber-600 dark:text-amber-400 shadow-xs' : 'text-slate-500 dark:text-zinc-400' }}">
                <span>Pending Antrean</span>
                <span
                    class="px-1.5 py-0.5 bg-amber-100 dark:bg-amber-950/80 text-amber-700 dark:text-amber-400 text-[10px] rounded-full">{{ $pendingCount }}</span>
            </button>
            <button type="button" wire:click="$set('statusFilter', 'approved')"
                class="px-3 py-1.5 text-xs font-bold rounded-md transition-all flex items-center space-x-2 {{ $statusFilter === 'approved' ? 'bg-white dark:bg-zinc-700 text-emerald-600 dark:text-emerald-400 shadow-xs' : 'text-slate-500 dark:text-zinc-400' }}">
                <span>Telah Disetujui</span>
                <span
                    class="px-1.5 py-0.5 bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-400 text-[10px] rounded-full">{{ $approvedCount }}</span>
            </button>
            <button type="button" wire:click="$set('statusFilter', 'all')"
                class="px-3 py-1.5 text-xs font-bold rounded-md transition-all {{ $statusFilter === 'all' ? 'bg-white dark:bg-zinc-700 text-indigo-600 dark:text-indigo-400 shadow-xs' : 'text-slate-500 dark:text-zinc-400' }}">
                Semua Data
            </button>
        </div>

        <div class="w-full md:w-72">
            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Cari komentar atau nama..."
                class="w-full px-3 py-2 bg-slate-50 dark:bg-zinc-800 text-slate-900 dark:text-zinc-100 text-sm border border-slate-300 dark:border-zinc-700 rounded-lg outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all">
        </div>
    </div>

    @if (!empty($selectedComments))
        <div
            class="flex items-center justify-between p-3.5 bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-900/40 rounded-xl">
            <div class="text-sm font-semibold text-indigo-900 dark:text-indigo-300">
                📦 {{ count($selectedComments) }} komentar dipilih untuk aksi massal
            </div>
            <div class="flex items-center space-x-2">
                @if ($statusFilter !== 'approved')
                    <button type="button" wire:click="bulkApprove"
                        class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-md shadow-xs transition-colors">
                        Setujui Semua
                    </button>
                @endif
                <button type="button" wire:click="bulkReject" wire:confirm="Hapus seluruh komentar yang dipilih?"
                    class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-md shadow-xs transition-colors">
                    Hapus Semua
                </button>
            </div>
        </div>
    @endif

    <div
        class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="border-b border-slate-200 dark:border-zinc-800 bg-slate-50 dark:bg-zinc-800/40 text-xs font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-wider">
                        <th class="py-3 px-4 w-12 text-center">
                            <input type="checkbox" wire:model.live="selectAll"
                                class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        </th>
                        <th class="py-3 px-4 w-52">Komentator</th>
                        <th class="py-3 px-4">Isi Komentar</th>
                        <th class="py-3 px-4 w-44">Tautan Berita</th>
                        <th class="py-3 px-4 w-40 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800 text-sm">
                    @forelse($comments as $comment)
                        <tr
                            class="hover:bg-slate-50/60 dark:hover:bg-zinc-800/30 transition-colors {{ in_array($comment->id, $selectedComments) ? 'bg-indigo-50/20 dark:bg-indigo-950/10' : '' }}">
                            <td class="py-4 px-4 text-center">
                                <input type="checkbox" wire:model.live="selectedComments" value="{{ $comment->id }}"
                                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            </td>

                            <td class="py-4 px-4">
                                <div class="flex items-center space-x-2.5">
                                    <img src="{{ $comment->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->name) }}"
                                        class="w-8 h-8 rounded-full bg-slate-200 shrink-0" alt="avatar">
                                    <div class="truncate">
                                        <h4 class="font-semibold text-slate-800 dark:text-zinc-200 truncate">
                                            {{ $comment->user->name }}</h4>
                                        <p class="text-xs text-slate-400 dark:text-zinc-500 truncate">
                                            {{ $comment->user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4">
                                <div class="space-y-0.5">
                                    <p
                                        class="text-slate-700 dark:text-zinc-300 leading-relaxed font-medium break-words">
                                        {{ $comment->content }}
                                    </p>
                                    <span class="text-[11px] text-slate-400 block">
                                        📅 dikirim {{ $comment->created_at->format('d M Y - H:i') }}
                                        ({{ $comment->created_at->diffForHumans() }})
                                    </span>
                                </div>
                            </td>

                            <td class="py-4 px-4">
                                <div class="text-xs text-slate-500 dark:text-zinc-400 font-medium truncate max-w-[160px]"
                                    title="{{ $comment->article->title }}">
                                    📄 {{ $comment->article->title }}
                                </div>
                            </td>

                            <td class="py-4 px-4 text-right shrink-0">
                                <div class="flex items-center justify-end space-x-2">
                                    @if (!$comment->is_approved)
                                        <button type="button" wire:click="approveComment({{ $comment->id }})"
                                            class="px-2.5 py-1 text-xs font-bold bg-emerald-600 dark:bg-emerald-500 hover:bg-emerald-700 text-white rounded shadow-2xs transition-colors">
                                            Approve
                                        </button>
                                    @endif
                                    <button type="button" wire:click="rejectComment({{ $comment->id }})"
                                        wire:confirm="Yakin ingin menghapus/menolak komentar ini?"
                                        class="px-2.5 py-1 text-xs font-bold bg-white dark:bg-zinc-800 text-rose-600 dark:text-rose-400 border border-slate-200 dark:border-zinc-700 hover:bg-rose-50 dark:hover:bg-rose-950/20 rounded shadow-2xs transition-all">
                                        Reject
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="text-center py-10 text-slate-400 dark:text-zinc-500 font-medium bg-slate-50/30 dark:bg-transparent">
                                📬 Tidak ada komentar dalam kategori/pencarian ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($comments->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-zinc-800 bg-slate-50 dark:bg-zinc-900/40">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
</div>
