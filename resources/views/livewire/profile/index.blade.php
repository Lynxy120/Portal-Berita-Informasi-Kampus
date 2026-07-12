<div class="space-y-6 p-6 min-h-screen bg-slate-50 dark:bg-zinc-950 transition-colors duration-300">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">Profil Saya</h1>
            <p class="text-sm text-slate-500 dark:text-zinc-400">Lihat dan kelola informasi profil Anda.</p>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <div class="border-b border-slate-200 dark:border-zinc-800">
        <nav class="flex gap-1 -mb-px" aria-label="Profile tabs">
            <button wire:click="switchTab('profile')"
                class="px-4 py-2.5 text-sm font-medium border-b-2 transition-colors {{ $activeTab === 'profile' ? 'border-indigo-600 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400' : 'border-transparent text-slate-500 dark:text-zinc-400 hover:text-slate-700 dark:hover:text-zinc-300 hover:border-slate-300 dark:hover:border-zinc-600' }}">
                👤 Profil
            </button>
            <button wire:click="switchTab('liked')"
                class="px-4 py-2.5 text-sm font-medium border-b-2 transition-colors {{ $activeTab === 'liked' ? 'border-indigo-600 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400' : 'border-transparent text-slate-500 dark:text-zinc-400 hover:text-slate-700 dark:hover:text-zinc-300 hover:border-slate-300 dark:hover:border-zinc-600' }}">
                ❤️ Berita Disukai
                @if ($user->liked_articles_count > 0)
                    <span class="ml-1 px-1.5 py-0.5 text-[10px] font-semibold rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300">{{ $user->liked_articles_count }}</span>
                @endif
            </button>
            <button wire:click="switchTab('notifications')"
                class="px-4 py-2.5 text-sm font-medium border-b-2 transition-colors {{ $activeTab === 'notifications' ? 'border-indigo-600 text-indigo-600 dark:border-indigo-400 dark:text-indigo-400' : 'border-transparent text-slate-500 dark:text-zinc-400 hover:text-slate-700 dark:hover:text-zinc-300 hover:border-slate-300 dark:hover:border-zinc-600' }}">
                🔔 Notifikasi
                @if ($unreadCount > 0)
                    <span class="ml-1 px-1.5 py-0.5 text-[10px] font-semibold rounded-full bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300">{{ $unreadCount }}</span>
                @endif
            </button>
        </nav>
    </div>

    {{-- Tab Content --}}
    <div>
        {{-- Profile Tab --}}
        @if ($activeTab === 'profile')
            <div class="max-w-2xl">
                <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs overflow-hidden">
                    {{-- Avatar Banner --}}
                    <div class="h-28 bg-gradient-to-r from-indigo-500 to-purple-600"></div>

                    <div class="px-6 pb-6">
                        <div class="flex items-end gap-4 -mt-10">
                            <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=128' }}"
                                alt="{{ $user->name }}"
                                class="w-20 h-20 rounded-xl border-4 border-white dark:border-zinc-900 shadow-sm object-cover">
                            <div class="pb-1">
                                <h2 class="text-lg font-bold text-slate-900 dark:text-zinc-50">{{ $user->name }}</h2>
                                <span class="inline-flex items-center px-2 py-0.5 text-xs font-semibold rounded-full
                                    {{ $user->role === 'admin' ? 'bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300' : ($user->role === 'editor' ? 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300' : 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                        </div>

                        {{-- Profile Info --}}
                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-zinc-800/50 rounded-lg">
                                <span class="text-slate-400 dark:text-zinc-500">📧</span>
                                <div>
                                    <p class="text-xs text-slate-400 dark:text-zinc-500">Email</p>
                                    <p class="font-medium text-slate-700 dark:text-zinc-200">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-zinc-800/50 rounded-lg">
                                <span class="text-slate-400 dark:text-zinc-500">📅</span>
                                <div>
                                    <p class="text-xs text-slate-400 dark:text-zinc-500">Bergabung</p>
                                    <p class="font-medium text-slate-700 dark:text-zinc-200">{{ $user->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-zinc-800/50 rounded-lg">
                                <span class="text-slate-400 dark:text-zinc-500">📰</span>
                                <div>
                                    <p class="text-xs text-slate-400 dark:text-zinc-500">Artikel Ditulis</p>
                                    <p class="font-medium text-slate-700 dark:text-zinc-200">{{ number_format($user->articles_count) }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-zinc-800/50 rounded-lg">
                                <span class="text-slate-400 dark:text-zinc-500">❤️</span>
                                <div>
                                    <p class="text-xs text-slate-400 dark:text-zinc-500">Artikel Disukai</p>
                                    <p class="font-medium text-slate-700 dark:text-zinc-200">{{ number_format($user->liked_articles_count) }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Edit Form --}}
                        <div class="mt-6 pt-6 border-t border-slate-200 dark:border-zinc-800">
                            <h3 class="text-sm font-semibold text-slate-900 dark:text-zinc-50 mb-4">Edit Profil</h3>
                            <form wire:submit="updateProfile" class="space-y-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-1">Nama</label>
                                    <input type="text" wire:model="name" id="name"
                                        class="block w-full rounded-lg border-slate-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm"
                                        required>
                                    @error('name')
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-slate-700 dark:text-zinc-300 mb-1">Email</label>
                                    <input type="email" wire:model="email" id="email"
                                        class="block w-full rounded-lg border-slate-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm"
                                        required>
                                    @error('email')
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="flex items-center gap-4">
                                    <button type="submit"
                                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-zinc-900 transition">
                                        Simpan Perubahan
                                    </button>
                                    @if (session()->has('profile-updated'))
                                        <span class="text-sm text-emerald-600 dark:text-emerald-400">✓ Tersimpan</span>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        {{-- Liked News Tab --}}
        @elseif ($activeTab === 'liked')
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-zinc-50">Berita yang Anda Sukai</h2>
                    <span class="text-sm text-slate-500 dark:text-zinc-400">{{ number_format($user->liked_articles_count) }} artikel</span>
                </div>

                @if ($likedArticles->isEmpty())
                    <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-12 text-center">
                        <p class="text-4xl mb-3">🤍</p>
                        <p class="text-sm font-medium text-slate-500 dark:text-zinc-400">Anda belum menyukai artikel apa pun.</p>
                        <p class="text-xs text-slate-400 dark:text-zinc-500 mt-1">Mulai menjelajahi berita dan tekan tombol suka!</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($likedArticles as $article)
                            <a href="{{ route('articles.show', $article->slug) }}"
                                class="block bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs overflow-hidden hover:shadow-md transition-shadow group">
                                @if ($article->thumbnail)
                                    <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                                        class="h-40 w-full object-cover">
                                @else
                                    <div class="h-40 bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-950/50 dark:to-purple-950/50 flex items-center justify-center text-3xl">
                                        📰
                                    </div>
                                @endif
                                <div class="p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300">
                                            {{ $article->category->name }}
                                        </span>
                                        <time datetime="{{ $article->published_at->toIso8601String() }}" data-live-time
                                            class="text-[10px] text-slate-400 dark:text-zinc-500">{{ $article->published_at->diffForHumans() }}</time>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-800 dark:text-zinc-200 line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                        {{ $article->title }}
                                    </h3>
                                    <p class="text-xs text-slate-400 dark:text-zinc-500 mt-2 line-clamp-2">
                                        {{ $article->excerpt }}
                                    </p>
                                    <div class="flex items-center gap-3 mt-3 text-xs text-slate-400 dark:text-zinc-500">
                                        <span>👁️ {{ number_format($article->views) }}</span>
                                        <span>❤️ {{ number_format($article->likes_count ?? 0) }}</span>
                                        <span>✍️ {{ $article->user->name }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $likedArticles->links() }}
                    </div>
                @endif
            </div>

        {{-- Notifications Tab --}}
        @elseif ($activeTab === 'notifications')
            <div class="max-w-2xl">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-zinc-50">Notifikasi</h2>
                    @if ($unreadCount > 0)
                        <button wire:click="markAllNotificationsRead"
                            class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
                            Tandai semua sudah dibaca
                        </button>
                    @endif
                </div>

                @if ($notifications->isEmpty())
                    <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-12 text-center">
                        <p class="text-4xl mb-3">🔔</p>
                        <p class="text-sm font-medium text-slate-500 dark:text-zinc-400">Belum ada notifikasi.</p>
                    </div>
                @else
                    <div class="space-y-2">
                        @foreach ($notifications as $notification)
                            <div wire:click="markNotificationRead('{{ $notification->id }}')"
                                class="relative flex items-start gap-3 p-4 bg-white dark:bg-zinc-900 border rounded-xl shadow-xs cursor-pointer transition-colors
                                    {{ is_null($notification->read_at)
                                        ? 'border-indigo-200 dark:border-indigo-800/50 bg-indigo-50/30 dark:bg-indigo-950/20 hover:bg-indigo-50 dark:hover:bg-indigo-950/30'
                                        : 'border-slate-200 dark:border-zinc-800 hover:bg-slate-50 dark:hover:bg-zinc-800/50' }}">

                                {{-- Unread dot --}}
                                @if (is_null($notification->read_at))
                                    <span class="absolute top-4 right-4 h-2 w-2 rounded-full bg-indigo-500"></span>
                                @endif

                                <div class="shrink-0 mt-0.5">
                                    <span class="text-lg">📰</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-slate-800 dark:text-zinc-200">
                                        {{ $notification->data['title'] ?? 'Notifikasi baru' }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5 line-clamp-2">
                                        {{ $notification->data['message'] ?? '' }}
                                    </p>
                                    <time datetime="{{ $notification->created_at->toIso8601String() }}" data-live-time
                                        class="text-[10px] text-slate-400 dark:text-zinc-500 mt-1.5">{{ $notification->created_at->diffForHumans() }}</time>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
