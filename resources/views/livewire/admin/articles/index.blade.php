<div>
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">Articles</h1>
            <p class="text-sm text-slate-500 dark:text-zinc-400 mt-1">
                {{ auth()->user()->role === 'admin' ? 'Semua artikel di seluruh editor.' : 'Artikel milik Anda.' }}
            </p>
        </div>
        <a href="{{ route('admin.articles.create') }}"
            class="mt-3 sm:mt-0 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-zinc-900 transition">
            + Create Article
        </a>
    </div>

    {{-- Filters --}}
    <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex-1">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search articles..."
                class="block w-full rounded-md border-slate-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
        </div>
        <div class="flex items-center gap-2">
            <select wire:model.live="status"
                class="rounded-md border-slate-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                <option value="">All Status</option>
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Archived</option>
            </select>
            <select wire:model.live="perPage"
                class="rounded-md border-slate-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </div>
    </div>

    {{-- Summary Bar --}}
    <div class="mt-4 flex items-center gap-5 text-sm">
        <span class="inline-flex items-center gap-1.5 text-slate-500 dark:text-zinc-400">
            📁 {{ number_format($articles->total()) }} Artikel
        </span>
        <span class="inline-flex items-center gap-1.5 text-slate-500 dark:text-zinc-400">
            ❤️ {{ number_format($articles->sum('likes_count')) }} Total Likes
        </span>
        <span class="inline-flex items-center gap-1.5 text-slate-500 dark:text-zinc-400">
            👁️ {{ number_format($articles->sum('views')) }} Total Views
        </span>
        <span class="inline-flex items-center gap-1.5 text-slate-500 dark:text-zinc-400">
            👥 {{ number_format($totalFollowers) }} Newsletter Followers
        </span>
    </div>

    {{-- Articles Table --}}
    <div class="mt-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 shadow-sm rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-zinc-800 text-xs font-semibold text-slate-400 dark:text-zinc-500 uppercase tracking-wider bg-slate-50 dark:bg-zinc-800/50">
                        <th class="py-3 px-4">Artikel</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">👁️ Views</th>
                        <th class="py-3 px-4 text-center">❤️ Likes</th>
                        <th class="py-3 px-4 text-center">👥 Followers</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800 text-sm">
                    @forelse ($articles as $article)
                        <tr wire:key="article-{{ $article->id }}" class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    @if ($article->thumbnail)
                                        <img src="{{ $article->thumbnail_url }}" alt="" class="h-10 w-10 object-cover rounded-lg shrink-0 border border-slate-200 dark:border-zinc-700">
                                    @else
                                        <div class="h-10 w-10 rounded-lg bg-slate-100 dark:bg-zinc-800 flex items-center justify-center text-slate-400 dark:text-zinc-500 text-xs shrink-0">📄</div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 dark:text-zinc-200 truncate max-w-[280px]">{{ $article->title }}</p>
                                        <p class="text-xs text-slate-400 dark:text-zinc-500 mt-0.5">
                                            {{ $article->user->name }} · {{ $article->category->name }}
                                            @if ($article->is_featured)
                                                <span class="ml-1.5 px-1.5 py-0.5 text-[10px] font-semibold rounded bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300">★ Featured</span>
                                            @endif
                                        </p>
                                        <div class="flex flex-wrap gap-1 mt-1">
                                            @foreach ($article->tags->take(3) as $tag)
                                                <span class="px-1.5 py-0.5 text-[10px] rounded-full bg-slate-100 dark:bg-zinc-800 text-slate-500 dark:text-zinc-400">{{ $tag->name }}</span>
                                            @endforeach
                                            @if ($article->tags->count() > 3)
                                                <span class="px-1.5 py-0.5 text-[10px] text-slate-400">+{{ $article->tags->count() - 3 }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <select wire:change="changeStatus({{ $article->id }}, $event.target.value)"
                                    class="text-xs font-semibold rounded-full px-2.5 py-1 border-0 focus:ring-2 focus:ring-indigo-500
                                    {{ $article->status === 'published' ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300' : ($article->status === 'draft' ? 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300' : 'bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-400') }}">
                                    <option value="draft" @selected($article->status === 'draft')>Draft</option>
                                    <option value="published" @selected($article->status === 'published')>Published</option>
                                    <option value="archived" @selected($article->status === 'archived')>Archived</option>
                                </select>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="text-sm font-bold text-slate-700 dark:text-zinc-200">{{ number_format($article->views) }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="text-sm font-bold text-rose-600 dark:text-rose-400">{{ number_format($article->likes_count ?? 0) }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($totalFollowers) }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                        class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 text-sm font-medium transition">Edit</a>
                                    <button wire:click="delete({{ $article->id }})"
                                        onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                        class="text-red-500 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 text-sm font-medium transition">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400 dark:text-zinc-500">
                                <p class="text-sm">No articles found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
</div>
