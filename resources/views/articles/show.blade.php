<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} - Campus News</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-zinc-950 text-zinc-100 antialiased min-h-screen selection:bg-purple-500 selection:text-white">

    <nav class="border-b border-zinc-900 bg-zinc-950/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="/" class="text-lg font-black tracking-wider text-white uppercase flex items-center gap-2">
                🏛️ <span class="bg-gradient-to-r from-white to-zinc-400 bg-clip-text text-transparent">CampusNews</span>
            </a>
            <a href="/" class="text-sm text-zinc-400 hover:text-white transition flex items-center gap-1">
                ← Kembali ke Mading
            </a>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 py-10">

        @if (session('status'))
            <div
                class="mb-6 p-4 text-sm text-emerald-400 bg-emerald-950/30 border border-emerald-900/50 rounded-2xl flex items-center gap-2">
                🎉 <span>{{ session('status') }}</span>
            </div>
        @endif

        <header class="mb-8">
            <div class="flex flex-wrap gap-2 mb-3">
                <span
                    class="px-3 py-1 text-xs font-semibold bg-purple-600/10 text-purple-400 border border-purple-500/20 rounded-full uppercase">
                    {{ $article->category->name }}
                </span>
                @foreach ($article->tags as $tag)
                    <span class="text-xs text-zinc-500">#{{ $tag->name }}</span>
                @endforeach
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white mb-4 leading-tight">
                {{ $article->title }}
            </h1>
            <div class="flex items-center gap-3 text-sm text-zinc-400">
                <div
                    class="w-6 h-6 rounded-full bg-zinc-800 flex items-center justify-center text-xs font-bold text-white">
                    {{ substr($article->user->name, 0, 1) }}
                </div>
                <span>Oleh <strong class="text-zinc-200">{{ $article->user->name }}</strong></span>
                <span>•</span>
                <span>{{ $article->created_at->diffForHumans() }}</span>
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
                class="mb-8 bg-zinc-900/50 border border-purple-900/30 p-4 rounded-2xl flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-xl">🎵</span>
                    <div>
                        <p class="text-xs text-purple-400 font-semibold tracking-wider uppercase">Musik Latar Berita</p>
                        <h4 class="text-sm font-bold text-white">{{ $article->musicTrack->title }}</h4>
                        <p class="text-xs text-zinc-400">{{ $article->musicTrack->artist }}</p>
                    </div>
                </div>
                <audio controls class="h-8 w-48 opacity-80" autoplay>
                    <source src="{{ $article->musicTrack->preview_url }}" type="audio/mpeg">
                    Browser kamu tidak mendukung pemutaran audio otomatis.
                </audio>
            </div>
        @endif

        @if ($article->thumbnail)
            <div class="mb-8 rounded-2xl overflow-hidden border border-zinc-900 aspect-video">
                <img src="{{ asset('storage/' . $article->thumbnail) }}" class="w-full h-full object-cover"
                    alt="Cover">
            </div>
        @endif

        <article
            class="prose prose-zinc prose-invert max-w-none mb-12 text-zinc-300 leading-relaxed text-base space-y-4">
            {!! $article->content !!}
        </article>

        <hr class="border-zinc-900 my-10">

        <section id="komentar" class="space-y-6">
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                💬 Diskusi Mahasiswa <span
                    class="text-xs font-normal bg-zinc-900 text-zinc-400 px-2.5 py-0.5 rounded-full border border-zinc-800">{{ $article->comments->count() }}</span>
            </h3>

            @auth
                <form action="{{ route('articles.comments.store', $article->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div
                        class="relative rounded-2xl border border-zinc-800 bg-zinc-900/20 focus-within:border-purple-500/50 transition p-2">
                        <textarea name="content" rows="3" required
                            class="w-full bg-transparent border-0 p-3 text-sm text-zinc-100 placeholder-zinc-500 focus:ring-0 focus:outline-none resize-none"
                            placeholder="Ketik aspirasi akademik atau tanggapanmu di sini..."></textarea>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-xs text-zinc-500">Berkomentar sebagai <span
                                class="text-purple-400 font-medium">{{ Auth::user()->name }}</span></p>
                        <button type="submit"
                            class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-semibold tracking-wide transition shadow-md shadow-purple-900/20 cursor-pointer">
                            Kirim Aspirasi
                        </button>
                    </div>
                </form>
            @else
                <div class="p-6 bg-zinc-900/30 border border-zinc-900 rounded-2xl text-center">
                    <p class="text-sm text-zinc-400 mb-3">Kamu harus login terlebih dahulu memakai akun Google Kampus untuk
                        dapat mengirimkan komentar.</p>
                    <a href="/auth/google"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-zinc-900 border border-zinc-800 hover:bg-zinc-800/80 rounded-xl text-xs font-medium text-white transition">
                        🔑 Sign In with Google
                    </a>
                </div>
            @endauth

            <div class="space-y-4 mt-6">
                @forelse($article->comments as $comment)
                    <div class="p-4 bg-zinc-900/20 border border-zinc-900 rounded-2xl flex items-start gap-3.5">
                        <img src="{{ $comment->user->avatar ?? 'https://ui-avatars.com/api/?background=27272a&color=a1a1aa&name=' . urlencode($comment->user->name) }}"
                            class="w-9 h-9 rounded-full object-cover border border-zinc-800" alt="Avatar">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-sm font-semibold text-zinc-200 truncate">{{ $comment->user->name }}
                                </h4>
                                <span
                                    class="text-[10px] text-zinc-500 whitespace-nowrap">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-zinc-400 mt-1.5 leading-relaxed">
                                {{ $comment->content }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center border border-dashed border-zinc-900 rounded-2xl">
                        <p class="text-sm text-zinc-500 italic">Belum ada diskusi di mading ini. Jadilah pelopor diskusi
                            pertama!</p>
                    </div>
                @endforelse
            </div>
        </section>

    </main>
</body>

</html>
