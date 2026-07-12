<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} - Campus News</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.dark-mode-init')
</head>

<body class="bg-slate-50 dark:bg-zinc-950 text-slate-900 dark:text-zinc-100 antialiased min-h-screen transition-colors duration-200 selection:bg-purple-500 selection:text-white">

    <nav class="border-b border-slate-200 dark:border-zinc-900 bg-white/80 dark:bg-zinc-950/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="/" class="text-lg font-black tracking-wider text-indigo-600 dark:text-white uppercase flex items-center gap-2">
                🏛️ <span class="bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-white dark:to-zinc-400 bg-clip-text text-transparent">CampusNews</span>
            </a>
            <div class="flex items-center gap-3">
                <button
                    x-data
                    x-on:click="
                        const html = document.documentElement;
                        const isDark = html.classList.toggle('dark');
                        localStorage.setItem('dark-mode', isDark ? 'true' : 'false');
                    "
                    type="button"
                    class="p-2 rounded-full text-slate-500 dark:text-zinc-400 hover:bg-slate-100 dark:hover:bg-zinc-800 transition"
                    aria-label="Toggle dark mode"
                >
                    <svg class="h-5 w-5 hidden dark:block text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg class="h-5 w-5 block dark:hidden text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>

                @auth
                    <div x-data="{ open: false }" class="relative">
                        <button x-on:click="open = !open" class="flex items-center gap-2 bg-slate-100 dark:bg-zinc-800 px-3 py-1.5 rounded-full hover:bg-slate-200 dark:hover:bg-zinc-700 transition">
                            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}"
                                class="w-6 h-6 rounded-full border border-indigo-500" alt="Avatar">
                            <span class="text-xs font-bold max-w-[100px] truncate text-slate-700 dark:text-zinc-200">{{ auth()->user()->name }}</span>
                            <svg class="w-3 h-3 text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-on:click.away="open = false" x-transition
                            class="absolute right-0 mt-2 w-48 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-lg py-1 z-50">
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-zinc-300 hover:bg-slate-50 dark:hover:bg-zinc-800 transition">
                                👤 Profil Saya
                            </a>
                            @if (in_array(auth()->user()->role, ['admin', 'editor']))
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-zinc-300 hover:bg-slate-50 dark:hover:bg-zinc-800 transition">
                                    📊 Dashboard
                                </a>
                            @endif
                            <hr class="border-slate-100 dark:border-zinc-800 my-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-slate-50 dark:hover:bg-zinc-800 transition">
                                    🚪 Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('auth.google.redirect') }}"
                        class="flex items-center gap-2 bg-white text-slate-700 dark:bg-zinc-800 dark:text-zinc-200 border border-slate-200 dark:border-zinc-700 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-50 dark:hover:bg-zinc-700 transition shadow-xs">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-4 h-4" alt="Google Logo">
                        <span>Sign In</span>
                    </a>
                @endauth

                <a href="/" class="text-sm text-slate-500 dark:text-zinc-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition hidden sm:flex items-center gap-1">
                    ← Mading
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 py-10">

        @if (session('status'))
            <div
                class="mb-6 p-4 text-sm text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/50 rounded-2xl flex items-center gap-2">
                🎉 <span>{{ session('status') }}</span>
            </div>
        @endif

        <header class="mb-8">
            <div class="flex flex-wrap gap-2 mb-3">
                <span
                    class="px-3 py-1 text-xs font-semibold bg-purple-100 dark:bg-purple-600/10 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-500/20 rounded-full uppercase">
                    {{ $article->category->name }}
                </span>
                @foreach ($article->tags as $tag)
                    <span class="text-xs text-slate-400 dark:text-zinc-500">#{{ $tag->name }}</span>
                @endforeach
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-4 leading-tight">
                {{ $article->title }}
            </h1>
            <div class="flex items-center gap-3 text-sm text-slate-500 dark:text-zinc-400">
                <div
                    class="w-6 h-6 rounded-full bg-slate-200 dark:bg-zinc-800 flex items-center justify-center text-xs font-bold text-slate-600 dark:text-white">
                    {{ substr($article->user->name, 0, 1) }}
                </div>
                <span>Oleh <strong class="text-slate-700 dark:text-zinc-200">{{ $article->user->name }}</strong></span>
                <span>•</span>
                <time datetime="{{ $article->created_at->toIso8601String() }}" data-live-time>{{ $article->created_at->diffForHumans() }}</time>
                <span>•</span>
                <span class="flex items-center gap-1">👁️ {{ $article->views }} Pembaca</span>
                <span>•</span>
                <span class="flex items-center gap-1">❤️ {{ $article->likes_count ?? $article->likes()->count() }} Suka</span>
            </div>

            <div class="flex items-center gap-3 mt-4">
                <livewire:article.like-button :articleId="$article->id" :key="'like-'.$article->id" />
                <livewire:article.subscribe-button :categoryId="$article->category_id" :key="'sub-'.$article->category_id" />
            </div>
        </header>

        @if ($article->musicTrack)
            <div
                class="mb-8 bg-slate-100 dark:bg-zinc-900/50 border border-purple-200 dark:border-purple-900/30 p-4 rounded-2xl flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-xl">🎵</span>
                    <div>
                        <p class="text-xs text-purple-600 dark:text-purple-400 font-semibold tracking-wider uppercase">Musik Latar Berita</p>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ $article->musicTrack->title }}</h4>
                        <p class="text-xs text-slate-500 dark:text-zinc-400">{{ $article->musicTrack->artist }}</p>
                    </div>
                </div>
                <audio controls class="h-8 w-48 opacity-80" autoplay>
                    <source src="{{ $article->musicTrack->preview_url }}" type="audio/mpeg">
                    Browser kamu tidak mendukung pemutaran audio otomatis.
                </audio>
            </div>
        @endif

        @if ($article->thumbnail)
            <div class="mb-8 rounded-2xl overflow-hidden border border-slate-200 dark:border-zinc-900 aspect-video">
                <img src="{{ asset('storage/' . $article->thumbnail) }}" class="w-full h-full object-cover"
                    alt="Cover">
            </div>
        @endif

        <article
            class="prose prose-slate dark:prose-invert prose-zinc max-w-none mb-12 text-slate-700 dark:text-zinc-300 leading-relaxed text-base space-y-4">
            {!! $article->content !!}
        </article>

        <hr class="border-slate-200 dark:border-zinc-900 my-10">

        <section id="komentar" class="space-y-6">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                💬 Diskusi Mahasiswa <span
                    class="text-xs font-normal bg-slate-100 dark:bg-zinc-900 text-slate-500 dark:text-zinc-400 px-2.5 py-0.5 rounded-full border border-slate-200 dark:border-zinc-800">{{ $article->comments->count() }}</span>
            </h3>

            @auth
                <form action="{{ route('articles.comments.store', $article->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div
                        class="relative rounded-2xl border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/20 focus-within:border-purple-500/50 transition p-2">
                        <textarea name="content" rows="3" required
                            class="w-full bg-transparent border-0 p-3 text-sm text-slate-900 dark:text-zinc-100 placeholder-slate-400 dark:placeholder-zinc-500 focus:ring-0 focus:outline-none resize-none"
                            placeholder="Ketik aspirasi akademik atau tanggapanmu di sini..."></textarea>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-xs text-slate-400 dark:text-zinc-500">Berkomentar sebagai <span
                                class="text-purple-600 dark:text-purple-400 font-medium">{{ Auth::user()->name }}</span></p>
                        <button type="submit"
                            class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-semibold tracking-wide transition shadow-md shadow-purple-900/20 cursor-pointer">
                            Kirim Aspirasi
                        </button>
                    </div>
                </form>
            @else
                <div class="p-6 bg-slate-100 dark:bg-zinc-900/30 border border-slate-200 dark:border-zinc-900 rounded-2xl text-center">
                    <p class="text-sm text-slate-500 dark:text-zinc-400 mb-3">Kamu harus login terlebih dahulu memakai akun Google Kampus untuk
                        dapat mengirimkan komentar.</p>
                    <a href="{{ route('auth.google.redirect') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 hover:bg-slate-50 dark:hover:bg-zinc-800/80 rounded-xl text-xs font-medium text-slate-700 dark:text-white transition">
                        🔑 Sign In with Google
                    </a>
                </div>
            @endauth

            <div class="space-y-4 mt-6">
                @forelse($article->comments as $comment)
                    <div class="p-4 bg-white dark:bg-zinc-900/20 border border-slate-200 dark:border-zinc-900 rounded-2xl flex items-start gap-3.5">
                        <img src="{{ $comment->user->avatar ?? 'https://ui-avatars.com/api/?background=e5e7eb&color=374151&name=' . urlencode($comment->user->name) }}"
                            class="w-9 h-9 rounded-full object-cover border border-slate-200 dark:border-zinc-800" alt="Avatar">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-sm font-semibold text-slate-800 dark:text-zinc-200 truncate">{{ $comment->user->name }}
                                </h4>
                                <time datetime="{{ $comment->created_at->toIso8601String() }}" data-live-time
                                    class="text-[10px] text-slate-400 dark:text-zinc-500 whitespace-nowrap">{{ $comment->created_at->diffForHumans() }}</time>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-zinc-400 mt-1.5 leading-relaxed">
                                {{ $comment->content }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center border border-dashed border-slate-200 dark:border-zinc-900 rounded-2xl">
                        <p class="text-sm text-slate-400 dark:text-zinc-500 italic">Belum ada diskusi di mading ini. Jadilah pelopor diskusi
                            pertama!</p>
                    </div>
                @endforelse
            </div>
        </section>

    </main>

    @include('partials.live-time')
</body>

</html>
