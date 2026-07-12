<div>
    <div class="sm:flex sm:items-center sm:justify-between">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Articles</h1>
        <a href="{{ route('admin.articles.create') }}"
            class="mt-3 sm:mt-0 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-900">
            Create New Article
        </a>
    </div>

    <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex-1">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search articles..."
                class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </div>
        <div class="flex items-center gap-2">
            <select wire:model.live="status"
                class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <option value="">All Status</option>
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Archived</option>
            </select>
            <select wire:model.live="perPage"
                class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </div>
    </div>

    <div class="flex items-center gap-4 mt-4 text-sm text-gray-500 dark:text-gray-400">
        <span class="inline-flex items-center gap-1.5">
            <span class="text-base">❤️</span>
            {{ number_format($articles->sum('likes_count')) }} Total Likes
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="text-base">👥</span>
            {{ number_format($totalFollowers) }} Newsletter Followers
        </span>
    </div>

    <div class="mt-6 bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($articles as $article)
                <li wire:key="article-{{ $article->id }}">
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3">
                                    @if ($article->thumbnail)
                                        <img src="{{ $article->thumbnail_url }}" alt="Thumbnail"
                                            class="h-10 w-10 object-cover rounded">
                                    @endif
                                    <div>
                                        <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400 truncate">
                                            {{ $article->title }}
                                        </p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            By {{ $article->user->name }} · {{ $article->category->name }}
                                            <span
                                                class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    {{ $article->status === 'published' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : ($article->status === 'draft' ? 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300') }}">
                                                {{ ucfirst($article->status) }}
                                            </span>
                                            @if ($article->is_featured)
                                                <span
                                                    class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200">Featured</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.articles.edit', $article) }}"
                                    class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">Edit</a>
                                <button wire:click="delete({{ $article->id }})"
                                    onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                    class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300">Delete</button>
                                <select wire:change="changeStatus({{ $article->id }}, $event.target.value)"
                                    class="text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md">
                                    <option value="draft" @selected($article->status === 'draft')>Draft</option>
                                    <option value="published" @selected($article->status === 'published')>Published</option>
                                    <option value="archived" @selected($article->status === 'archived')>Archived</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <div class="flex flex-wrap gap-1">
                                @foreach ($article->tags as $tag)
                                    <span wire:key="article-{{ $article->id }}-tag-{{ $tag->id }}"
                                        class="px-2 py-1 text-xs rounded-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                            <div class="flex items-center gap-3 text-xs text-gray-400 dark:text-gray-500 shrink-0">
                                <span title="Likes">❤️ {{ $article->likes_count ?? 0 }}</span>
                                <span title="Views">👁️ {{ number_format($article->views) }}</span>
                                <span title="Newsletter Followers">👥 {{ number_format($totalFollowers) }}</span>
                            </div>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">No articles found.</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
</div>
