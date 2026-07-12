<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mading Digital - Portal Berita Kampus</title>
    <script>
        (function() {
            var stored = localStorage.getItem('dark-mode');
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            var isDark = stored !== null ? stored === 'true' : prefersDark;
            if (isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @custom-variant dark (&:where(.dark, .dark *));
    </style>
</head>

<body class="bg-slate-50 text-slate-900 dark:bg-zinc-950 dark:text-zinc-50 transition-colors duration-200">

    <nav
        class="sticky top-0 z-50 bg-white/80 dark:bg-zinc-900/80 backdrop-blur-md border-b border-slate-200 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-2 font-extrabold text-xl tracking-tight text-indigo-600 dark:text-indigo-400">
                    🏛️ <span
                        class="bg-gradient-to-r eloquence from-indigo-600 to-purple-600 bg-clip-text text-transparent dark:from-indigo-400 dark:to-purple-400">CAMPUSNEWS</span>
                </a>

                <div class="flex items-center gap-4">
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

                    @guest
                        <a href="{{ route('auth.google.redirect') }}"
                            class="flex items-center gap-2 bg-white text-slate-700 dark:bg-zinc-800 dark:text-zinc-200 border border-slate-200 dark:border-zinc-700 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-50 dark:hover:bg-zinc-700 transition shadow-xs">
                            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-4 h-4"
                                alt="Google Logo">
                            <span>Sign In</span>
                        </a>
                        <a href="/login"
                            class="text-sm font-medium text-slate-600 dark:text-zinc-400 hover:text-indigo-600 dark:hover:text-indigo-400">Panel
                            Staff</a>
                    @endguest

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
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    <!-- Alert Sistem Debugging (Taruh di bawah </nav>) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if (session('error'))
            <div
                class="p-4 mb-4 text-sm text-red-800 rounded-2xl bg-red-50 dark:bg-zinc-900 dark:text-red-400 border border-red-200 dark:border-red-900/50">
                💥 <strong>Gagal Login:</strong> {{ session('error') }}
            </div>
        @endif

        @if (session('status'))
            <div
                class="p-4 mb-4 text-sm text-emerald-800 rounded-2xl bg-emerald-50 dark:bg-zinc-900 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/50">
                🎉 {{ session('status') }}
            </div>
        @endif
    </div>

    @if ($featuredArticles->isNotEmpty() && !request('category') && !request('tag') && !request('search'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <h2 class="text-xs font-bold tracking-widest text-indigo-600 dark:text-indigo-400 uppercase mb-3">🔥 Berita
                Unggulan Kampus</h2>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @php $mainFeature = $featuredArticles->first(); @endphp

                <div
                    class="lg:col-span-2 relative group overflow-hidden rounded-2xl bg-slate-900 aspect-video lg:aspect-auto lg:h-[420px] shadow-md">

                    <a href="{{ route('articles.show', $mainFeature->slug) }}" class="absolute inset-0 block group">
                        <img src="{{ $mainFeature->thumbnail ? asset('storage/' . $mainFeature->thumbnail) : 'https://placehold.co/800x500/png?text=No+Image' }}"
                            class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:scale-105 transition duration-500"
                            alt="{{ $mainFeature->title }}">
                    </a>

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent pointer-events-none">
                    </div>

                    <div class="absolute bottom-0 p-6 sm:p-8 space-y-3 w-full z-10">
                        <span
                            class="inline-block px-3 py-1 bg-indigo-600 text-white text-xs font-bold rounded-md uppercase pointer-events-none">
                            {{ $mainFeature->category->name }}
                        </span>

                        <h3
                            class="text-xl sm:text-3xl font-extrabold text-white leading-tight hover:text-indigo-200 transition">
                            <a href="{{ route('articles.show', $mainFeature->slug) }}" class="hover:underline">
                                {{ $mainFeature->title }}
                            </a>
                        </h3>

                        <p class="text-slate-300 text-sm line-clamp-2 max-w-2xl pointer-events-none">
                            {{ $mainFeature->excerpt ?? Str::limit(strip_tags($mainFeature->content), 160) }}
                        </p>

                        <div class="text-xs text-slate-400 font-medium pointer-events-none">
                            Oleh {{ $mainFeature->user->name }} •
                            @if ($mainFeature->published_at)
                                <time datetime="{{ $mainFeature->published_at->toIso8601String() }}" data-live-time>{{ $mainFeature->published_at->diffForHumans() }}</time>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-4 h-[420px]">
                    @foreach ($featuredArticles->skip(1) as $subFeature)
                        <div
                            class="flex-1 relative group overflow-hidden rounded-2xl bg-slate-900 shadow-sm min-h-[180px]">

                            <a href="{{ route('articles.show', $subFeature->slug) }}"
                                class="absolute inset-0 block group">
                                <img src="{{ $subFeature->thumbnail ? asset('storage/' . $subFeature->thumbnail) : 'https://placehold.co/600x300/png?text=No+Image' }}"
                                    class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:scale-105 transition duration-500"
                                    alt="{{ $subFeature->title }}">
                            </a>

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/50 to-transparent pointer-events-none">
                            </div>

                            <div class="absolute bottom-0 p-4 space-y-1 w-full z-10">
                                <span
                                    class="inline-block text-[10px] bg-purple-600 text-white px-2 py-0.5 font-bold rounded-sm uppercase pointer-events-none">
                                    {{ $subFeature->category->name }}
                                </span>

                                <h4
                                    class="text-md font-bold text-white line-clamp-2 leading-snug hover:text-purple-300 transition">
                                    <a href="{{ route('articles.show', $subFeature->slug) }}" class="hover:underline">
                                        {{ $subFeature->title }}
                                    </a>
                                </h4>

                                <div class="text-[10px] text-slate-400 pointer-events-none">
                                    Oleh {{ $subFeature->user->name }}
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div
            class="flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-slate-200 dark:border-zinc-800 pb-6 mb-8">
            <div class="flex flex-wrap items-center gap-2 overflow-x-auto pb-2 md:pb-0">
                <a href="{{ route('home') }}"
                    class="px-4 py-2 text-sm font-semibold rounded-xl transition {{ !request('category') ? 'bg-indigo-600 text-white' : 'bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-300 hover:bg-slate-200' }}">
                    📺 Semua Berita
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('home', ['category' => $cat->id, 'search' => request('search')]) }}"
                        class="px-4 py-2 text-sm font-semibold rounded-xl transition {{ request('category') == $cat->id ? 'bg-indigo-600 text-white' : 'bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-300 hover:bg-slate-200' }}">
                        {{ $cat->name }} <span class="text-xs opacity-60">({{ $cat->articles_count }})</span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('home') }}" class="relative w-full md:w-80">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari info mading kampus..."
                    class="w-full bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl pl-4 pr-10 py-2.5 text-sm outline-hidden focus:ring-2 focus:ring-indigo-500">
                <button type="submit" class="absolute right-3 top-3 text-slate-400 hover:text-indigo-600">🔍</button>
            </form>
        </div>

        @if (request('search') || request('tag') || request('category'))
            <div class="mb-6 flex items-center justify-between text-sm text-slate-500 dark:text-zinc-400">
                <p>Menampilkan hasil filter untuk: <span
                        class="font-bold text-indigo-600 dark:text-indigo-400">"{{ request('search') ?? (request('tag') ?? 'Kategori Terpilih') }}"</span>
                </p>
                <a href="{{ route('home') }}" class="text-xs text-red-500 font-semibold hover:underline">❌ Bersihkan
                    Filter</a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <div class="lg:col-span-3 space-y-8">
                @if ($articles->isEmpty())
                    <div
                        class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-12 text-center">
                        <span class="text-4xl">📭</span>
                        <h3 class="text-md font-bold mt-4 text-slate-800 dark:text-zinc-200">Mading Masih Kosong</h3>
                        <p class="text-sm text-slate-400 mt-1">Tidak ada pengumuman atau artikel berita yang sesuai
                            dengan filter Anda.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($articles as $article)
                            <article
                                class="flex flex-col bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl overflow-hidden shadow-xs hover:shadow-md transition duration-200">

                                <div class="relative aspect-[4/3] bg-slate-100 dark:bg-zinc-800">
                                    <a href="{{ route('articles.show', $article->slug) }}"
                                        class="block w-full h-full overflow-hidden group">
                                        <img src="{{ $article->thumbnail ? asset('storage/' . $article->thumbnail) : 'https://placehold.co/600x450/png?text=No+Image' }}"
                                            class="w-full h-full object-cover transition duration-300 group-hover:scale-105"
                                            alt="{{ $article->title }}">
                                    </a>

                                    <span
                                        class="absolute top-3 left-3 text-[10px] font-bold bg-white/90 dark:bg-zinc-900/90 text-indigo-600 dark:text-indigo-400 px-2 py-1 rounded-md shadow-xs uppercase pointer-events-none">
                                        {{ $article->category->name }}
                                    </span>

                                    @if ($article->musicTrack)
                                        <div class="absolute bottom-3 right-3 z-10">
                                            <button onclick="toggleAudio('audio-{{ $article->id }}', this)"
                                                class="w-8 h-8 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center shadow-md transition transform active:scale-95 cursor-pointer"
                                                title="Dengarkan Musik Latar: {{ $article->musicTrack->title }}">
                                                ▶️
                                            </button>
                                            <audio id="audio-{{ $article->id }}"
                                                src="{{ $article->musicTrack->preview_url }}"></audio>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                    <div class="space-y-2">
                                        <div class="text-[11px] text-slate-400 font-medium">
                                            @if ($article->published_at)
                                                <time datetime="{{ $article->published_at->toIso8601String() }}" data-live-time>{{ $article->published_at->diffForHumans() }}</time>
                                            @else
                                                Draft
                                            @endif
                                            • 👁️ {{ $article->views }} Views
                                        </div>

                                        <h3
                                            class="text-base font-bold text-slate-900 dark:text-zinc-50 leading-snug line-clamp-2 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                            <a href="{{ route('articles.show', $article->slug) }}">
                                                {{ $article->title }}
                                            </a>
                                        </h3>

                                        <p
                                            class="text-xs text-slate-500 dark:text-zinc-400 line-clamp-3 leading-relaxed">
                                            {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 120) }}
                                        </p>
                                    </div>

                                    <div class="pt-3 border-t border-slate-100 dark:border-zinc-800 space-y-3">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-5 h-5 rounded-full bg-slate-300 overflow-hidden text-[10px] flex items-center justify-center font-bold text-slate-600">
                                                👤
                                            </div>
                                            <span class="text-[11px] font-semibold text-slate-600 dark:text-zinc-300">
                                                Oleh {{ $article->user->name }}
                                            </span>
                                        </div>

                                        @if ($article->tags->isNotEmpty())
                                            <div class="flex flex-wrap gap-1">
                                                @foreach ($article->tags->take(2) as $t)
                                                    <a href="{{ route('home', ['tag' => $t->slug]) }}"
                                                        class="text-[10px] bg-slate-100 dark:bg-zinc-800 px-2 py-0.5 text-slate-500 rounded-sm hover:bg-indigo-50 hover:text-indigo-600 transition">
                                                        #{{ $t->name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                            </article>
                        @endforeach
                    </div>

                    <div class="pt-4">
                        {{ $articles->links() }}
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                @guest
                    <div
                        class="p-5 bg-gradient-to-br from-indigo-600 to-purple-700 text-white rounded-2xl shadow-sm space-y-4">
                        <h3 class="text-md font-bold leading-snug">Sampaikan Suaramu di Portal Berita Kampus! 💬</h3>
                        <p class="text-xs text-indigo-100 leading-relaxed">Login sekarang menggunakan email ac.id Google
                            Anda untuk dapat menyematkan opini dan komentar diskusi langsung pada mading digital atau
                            aplikasi mobile.</p>
                        <a href="{{ route('auth.google.redirect') }}"
                            class="w-full flex items-center justify-center gap-3 bg-white text-slate-800 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-50 transition shadow-md">
                            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-4 h-4"
                                alt="Google Logo">
                            <span>Hubungkan Akun Google</span>
                        </a>
                    </div>
                @endguest

                <div
                    class="p-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl shadow-xs">
                    <h4 class="text-xs font-extrabold tracking-wider text-slate-400 dark:text-zinc-500 uppercase mb-3">
                        🏷️ Eksplorasi Tag</h4>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse($tags as $tag)
                            <a href="{{ route('home', ['tag' => $tag->slug]) }}"
                                class="text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-100 dark:border-zinc-700 px-2.5 py-1 rounded-lg text-slate-600 dark:text-zinc-300 hover:border-indigo-500 dark:hover:border-indigo-400 transition font-medium {{ request('tag') == $tag->slug ? 'border-indigo-600 bg-indigo-50 text-indigo-600' : '' }}">
                                #{{ $tag->name }}
                            </a>
                        @empty
                            <p class="text-xs text-slate-400 py-2">Belum ada tag metadata tersemat.</p>
                        @endforelse
                    </div>
                </div>

                <div class="text-center lg:text-left px-2 text-[11px] text-slate-400 space-y-1">
                    <p>© 2026 Campus News Portal. All Rights Reserved.</p>
                    <p class="font-medium text-slate-500">Proyek Mandiri UAS Pemrograman Berbasis Framework (Laravel).
                    </p>
                </div>
            </div>
        </div>
    </main>

    <script>
        let currentPlayingAudio = null;
        let currentPlayingButton = null;

        function toggleAudio(audioId, btn) {
            const audio = document.getElementById(audioId);

            if (!audio) return;

            if (currentPlayingAudio && currentPlayingAudio !== audio) {
                currentPlayingAudio.pause();
                currentPlayingAudio.currentTime = 0;
                currentPlayingButton.innerText = "▶️";
                currentPlayingButton.classList.remove('bg-red-500', 'hover:bg-red-600');
                currentPlayingButton.classList.add('bg-emerald-500', 'hover:bg-emerald-600');
            }

            if (audio.paused) {
                audio.play();
                btn.innerText = "⏸️";
                btn.classList.remove('bg-emerald-500', 'hover:bg-emerald-600');
                btn.classList.add('bg-red-500', 'hover:bg-red-600');
                currentPlayingAudio = audio;
                currentPlayingButton = btn;

                audio.onended = function() {
                    btn.innerText = "▶️";
                    btn.classList.remove('bg-red-500', 'hover:bg-red-600');
                    btn.classList.add('bg-emerald-500', 'hover:bg-emerald-600');
                    currentPlayingAudio = null;
                    currentPlayingButton = null;
                };
            } else {
                audio.pause();
                btn.innerText = "▶️";
                btn.classList.remove('bg-red-500', 'hover:bg-red-600');
                btn.classList.add('bg-emerald-500', 'hover:bg-emerald-600');
                currentPlayingAudio = null;
                currentPlayingButton = null;
            }
        }
    </script>

    @include('partials.live-time')
</body>

</html>
