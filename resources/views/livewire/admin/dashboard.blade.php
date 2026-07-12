<div class="space-y-6 p-6 min-h-screen bg-slate-50 dark:bg-zinc-950 transition-colors duration-300">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">Dashboard Analitik</h1>
            <p class="text-sm text-slate-500 dark:text-zinc-400">Ringkasan performa portal berita dan aktivitas
                komunitas.</p>
        </div>
        <div
            class="text-sm font-medium text-slate-500 dark:text-zinc-400 bg-white dark:bg-zinc-900 px-3 py-1.5 rounded-lg shadow-xs border border-slate-200 dark:border-zinc-800">
            🕒 Live Update: {{ now()->format('d M Y H:i') }} WIB
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5">
        <div
            class="p-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs flex items-center space-x-4">
            <div class="p-3 bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 rounded-lg">
                📁
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-zinc-400 uppercase tracking-wider">Total Artikel
                </p>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">{{ $stats['total_articles'] }}</h3>
                <span class="text-xs text-emerald-600 font-medium">● {{ $stats['published_articles'] }} Rilis</span>
            </div>
        </div>

        <div
            class="p-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs flex items-center space-x-4">
            <div class="p-3 bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 rounded-lg">
                👁️
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-zinc-400 uppercase tracking-wider">Total Pembaca
                    (Views)</p>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">
                    {{ number_format($stats['total_views']) }}</h3>
                <span class="text-xs text-slate-400 dark:text-zinc-500">Akumulasi seluruh berita</span>
            </div>
        </div>

        <div
            class="p-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs flex items-center space-x-4">
            <div class="p-3 bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 rounded-lg">
                ❤️
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-zinc-400 uppercase tracking-wider">Total Likes</p>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">
                    {{ number_format($stats['total_likes']) }}</h3>
                <span class="text-xs text-slate-400 dark:text-zinc-500">Interaksi pembaca</span>
            </div>
        </div>

        <div
            class="p-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 rounded-lg">
                🔔
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-zinc-400 uppercase tracking-wider">Newsletter
                    Followers</p>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">
                    {{ number_format($stats['total_subscribers']) }}</h3>
                <span class="text-xs text-slate-400 dark:text-zinc-500">Subscriber aktif</span>
            </div>
        </div>

        <div
            class="p-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs flex items-center space-x-4">
            <div class="p-3 bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 rounded-lg">
                💬
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-zinc-400 uppercase tracking-wider">Komentar
                    Pending</p>
                <h3 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">{{ $stats['pending_comments'] }}</h3>
                @if ($stats['pending_comments'] > 0)
                    <a href="{{ route('admin.comments') }}"
                        class="text-xs text-amber-600 dark:text-amber-400 font-semibold hover:underline">Butuh Moderasi
                        →</a>
                @else
                    <span class="text-xs text-emerald-600 font-medium">✓ Semua Bersih</span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div
            class="lg:col-span-2 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-5 shadow-xs">
            <h3 class="text-md font-bold text-slate-900 dark:text-zinc-50 mb-4">🔥 Artikel Terpopuler (Top 5 Views)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 dark:border-zinc-800 text-xs font-semibold text-slate-400 uppercase">
                            <th class="py-3 px-2">Judul Artikel</th>
                            <th class="py-3 px-2">Kategori</th>
                            <th class="py-3 px-2">Penulis</th>
                            <th class="py-3 px-2 text-right">Views</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800 text-sm">
                        @forelse($popularArticles as $art)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                <td class="py-3 px-2 font-medium text-slate-800 dark:text-zinc-200">
                                    <div class="truncate max-w-xs md:max-w-md">{{ $art->title }}</div>
                                </td>
                                <td class="py-3 px-2">
                                    <span
                                        class="text-xs px-2 py-1 rounded-md bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 font-medium">
                                        {{ $art->category->name }}
                                    </span>
                                </td>
                                <td class="py-3 px-2 text-slate-500 dark:text-zinc-400">{{ $art->user->name }}</td>
                                <td class="py-3 px-2 text-right font-bold text-slate-900 dark:text-zinc-100">
                                    {{ number_format($art->views) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-slate-400">Belum ada data artikel
                                    publik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-5 shadow-xs">
            <h3 class="text-md font-bold text-slate-900 dark:text-zinc-50 mb-4">📊 Distribusi Kategori</h3>
            <div class="space-y-4">
                @forelse($categories as $cat)
                    <div class="space-y-1">
                        <div class="flex justify-between text-sm font-medium">
                            <span class="text-slate-700 dark:text-zinc-300">{{ $cat->name }}</span>
                            <span class="text-slate-900 dark:text-zinc-100 font-bold">{{ $cat->articles_count }}
                                Artikel</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-zinc-800 h-2 rounded-full overflow-hidden">
                            @php
                                $percentage =
                                    $stats['total_articles'] > 0
                                        ? ($cat->articles_count / $stats['total_articles']) * 100
                                        : 0;
                            @endphp
                            <div class="bg-indigo-600 h-full rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-400 py-6 text-sm">Belum ada kategori terdaftar.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-5 shadow-xs">
        <h3 class="text-md font-bold text-slate-900 dark:text-zinc-50 mb-4">💬 Aktivitas Komentar Terbaru</h3>
        <div class="divide-y divide-slate-100 dark:divide-zinc-800">
            @forelse($recentComments as $comm)
                <div class="py-3 flex items-start justify-between space-x-4">
                    <div class="flex items-start space-x-3 truncate">
                        <img src="{{ $comm->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($comm->user->name) }}"
                            class="w-9 h-9 rounded-full bg-slate-200 shrink-0" alt="avatar">
                        <div class="truncate">
                            <p class="text-sm font-semibold text-slate-800 dark:text-zinc-200">
                                {{ $comm->user->name }}
                                <span class="text-xs font-normal text-slate-400">di artikel</span>
                                <span
                                    class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $comm->article->title }}</span>
                            </p>
                            <p class="text-sm text-slate-600 dark:text-zinc-400 italic truncate max-w-2xl">
                                "{{ $comm->content }}"</p>
                        </div>
                    </div>
                    <div class="shrink-0 flex items-center space-x-2">
                        <span class="text-xs text-slate-400">{{ $comm->created_at->diffForHumans() }}</span>
                        @if ($comm->is_approved)
                            <span
                                class="px-2 py-0.5 text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 rounded-md">Tayang</span>
                        @else
                            <span
                                class="px-2 py-0.5 text-xs font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 rounded-md">Pending</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-center text-slate-400 py-4 text-sm">Belum ada aktivitas komentar.</p>
            @endforelse
        </div>
    </div>
</div>
