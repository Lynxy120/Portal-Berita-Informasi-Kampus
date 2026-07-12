<div class="space-y-6 p-6 min-h-screen bg-slate-50 dark:bg-zinc-950 transition-colors duration-300" wire:poll.30s>

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-zinc-50">Dashboard Analitik</h1>
            <p class="text-sm text-slate-500 dark:text-zinc-400">Ringkasan performa portal berita dan aktivitas komunitas.</p>
        </div>
        <div class="text-sm font-medium text-slate-500 dark:text-zinc-400 bg-white dark:bg-zinc-900 px-3 py-1.5 rounded-lg shadow-xs border border-slate-200 dark:border-zinc-800">
            🕒 Live Update: {{ now()->format('d M Y H:i') }} WIB
        </div>
    </div>

    {{-- Aggregate Widgets --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        {{-- Total Artikel --}}
        <div class="p-4 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 rounded-lg text-lg">📁</div>
                <div>
                    <p class="text-[11px] font-medium text-slate-400 dark:text-zinc-500 uppercase tracking-wider">Artikel</p>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-zinc-50">{{ number_format($stats['total_articles']) }}</h3>
                </div>
            </div>
            <p class="mt-2 text-xs text-emerald-600 font-medium pl-[52px]">● {{ $stats['published_articles'] }} Rilis</p>
        </div>

        {{-- Total Views --}}
        <div class="p-4 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 rounded-lg text-lg">👁️</div>
                <div>
                    <p class="text-[11px] font-medium text-slate-400 dark:text-zinc-500 uppercase tracking-wider">Total Views</p>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-zinc-50">{{ number_format($stats['total_views']) }}</h3>
                </div>
            </div>
            <p class="mt-2 text-xs text-slate-400 dark:text-zinc-500 pl-[52px]">Akumulasi seluruh berita</p>
        </div>

        {{-- Total Likes --}}
        <div class="p-4 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 rounded-lg text-lg">❤️</div>
                <div>
                    <p class="text-[11px] font-medium text-slate-400 dark:text-zinc-500 uppercase tracking-wider">Likes</p>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-zinc-50">{{ number_format($stats['total_likes']) }}</h3>
                </div>
            </div>
            <p class="mt-2 text-xs text-slate-400 dark:text-zinc-500 pl-[52px]">Interaksi pembaca</p>
        </div>

        {{-- Editors --}}
        <div class="p-4 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 rounded-lg text-lg">✏️</div>
                <div>
                    <p class="text-[11px] font-medium text-slate-400 dark:text-zinc-500 uppercase tracking-wider">Editor</p>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-zinc-50">{{ $stats['total_editors'] }}</h3>
                </div>
            </div>
            <p class="mt-2 text-xs text-slate-400 dark:text-zinc-500 pl-[52px]">{{ $stats['active_editors'] }} Aktif menulis</p>
        </div>

        {{-- Tags & Categories --}}
        <div class="p-4 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-xs">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 rounded-lg text-lg">🏷️</div>
                <div>
                    <p class="text-[11px] font-medium text-slate-400 dark:text-zinc-500 uppercase tracking-wider">Tag & Kategori</p>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-zinc-50">{{ $stats['total_tags'] }} / {{ $stats['total_categories'] }}</h3>
                </div>
            </div>
            <p class="mt-2 text-xs text-slate-400 dark:text-zinc-500 pl-[52px]">{{ $stats['total_subscribers'] }} Subscribers 🔔</p>
        </div>
    </div>

    {{-- Second Row: Visitor Trend Chart + Trending Articles --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Visitor Trend Line Chart (SVG, no JS) --}}
        <div class="lg:col-span-2 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-5 shadow-xs">
            <h3 class="text-md font-bold text-slate-900 dark:text-zinc-50 mb-4">📈 Tren Pengunjung (7 Hari Terakhir)</h3>
            @php
                $chartWidth = 600;
                $chartHeight = 180;
                $paddingTop = 10;
                $paddingBottom = 30;
                $paddingLeft = 40;
                $paddingRight = 10;
                $graphWidth = $chartWidth - $paddingLeft - $paddingRight;
                $graphHeight = $chartHeight - $paddingTop - $paddingBottom;
                $labels = $dailyViews['labels'];
                $values = $dailyViews['values'];
                $maxVal = max($dailyViews['max'], 1);
                $pointCount = count($labels);
                $gap = $pointCount > 1 ? $graphWidth / ($pointCount - 1) : 0;
            @endphp
            <div class="overflow-x-auto">
                <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" class="w-full h-48" xmlns="http://www.w3.org/2000/svg">
                    {{-- Grid lines --}}
                    @for ($i = 0; $i <= 4; $i++)
                        @php
                            $y = $paddingTop + ($graphHeight / 4) * $i;
                            $gridVal = round($maxVal - ($maxVal / 4) * $i);
                        @endphp
                        <line x1="{{ $paddingLeft }}" y1="{{ $y }}" x2="{{ $chartWidth - $paddingRight }}" y2="{{ $y }}"
                            stroke="currentColor" stroke-opacity="0.08" stroke-width="1" />
                        <text x="{{ $paddingLeft - 6 }}" y="{{ $y + 4 }}" text-anchor="end"
                            class="fill-slate-400 dark:fill-zinc-500" font-size="10">{{ number_format($gridVal) }}</text>
                    @endfor

                    {{-- Data line + area fill --}}
                    @if ($pointCount > 0)
                        @php
                            $points = [];
                            foreach ($values as $i => $val) {
                                $x = $paddingLeft + $i * $gap;
                                $y = $paddingTop + $graphHeight - ($val / $maxVal * $graphHeight);
                                $points[] = "$x,$y";
                            }
                            $linePath = implode(' ', $points);
                            $areaPath = $linePath
                                . ' ' . ($paddingLeft + ($pointCount - 1) * $gap) . ',' . ($paddingTop + $graphHeight)
                                . ' ' . $paddingLeft . ',' . ($paddingTop + $graphHeight);
                        @endphp

                        {{-- Area gradient --}}
                        <defs>
                            <linearGradient id="areaGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#818cf8" stop-opacity="0.3" />
                                <stop offset="100%" stop-color="#818cf8" stop-opacity="0.02" />
                            </linearGradient>
                        </defs>
                        <polygon points="{{ $areaPath }}" fill="url(#areaGrad)" />

                        {{-- Line --}}
                        <polyline points="{{ $linePath }}" fill="none" stroke="#818cf8" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round" />

                        {{-- Dots + value labels --}}
                        @foreach ($values as $i => $val)
                            @php
                                $x = $paddingLeft + $i * $gap;
                                $y = $paddingTop + $graphHeight - ($val / $maxVal * $graphHeight);
                            @endphp
                            <circle cx="{{ $x }}" cy="{{ $y }}" r="4" fill="#818cf8" stroke="white" stroke-width="2"
                                class="dark:stroke-zinc-900" />
                            @if ($val > 0)
                                <text x="{{ $x }}" y="{{ $y - 8 }}" text-anchor="middle"
                                    class="fill-indigo-600 dark:fill-indigo-400" font-size="9" font-weight="600">{{ number_format($val) }}</text>
                            @endif
                        @endforeach
                    @endif

                    {{-- X-axis labels --}}
                    @foreach ($labels as $i => $label)
                        @php $x = $paddingLeft + $i * $gap; @endphp
                        <text x="{{ $x }}" y="{{ $chartHeight - 4 }}" text-anchor="middle"
                            class="fill-slate-400 dark:fill-zinc-500" font-size="10">{{ $label }}</text>
                    @endforeach
                </svg>
            </div>
            <p class="text-xs text-slate-400 dark:text-zinc-500 mt-2 text-center">Jumlah kunjungan halaman artikel per hari (7 hari terakhir).</p>
        </div>

        {{-- Top 3 Trending Articles --}}
        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-5 shadow-xs">
            <h3 class="text-md font-bold text-slate-900 dark:text-zinc-50 mb-1">🔥 Top 3 Trending</h3>
            <p class="text-xs text-slate-400 dark:text-zinc-500 mb-4">7 hari terakhir · Skor = Views×0.4 + Likes×0.6</p>
            <div class="space-y-3">
                @forelse($trendingArticles as $idx => $article)
                    @php
                        $medal = ['🥇', '🥈', '🥉'][$idx] ?? '';
                    @endphp
                    <div class="p-3 rounded-lg bg-slate-50 dark:bg-zinc-800/50 border border-slate-100 dark:border-zinc-800">
                        <div class="flex items-start gap-3">
                            <span class="text-lg mt-0.5">{{ $medal }}</span>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-slate-800 dark:text-zinc-200 truncate">{{ $article->title }}</p>
                                <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">
                                    {{ $article->category->name }} · {{ $article->user->name }}
                                </p>
                                <div class="flex items-center gap-3 mt-2 text-xs">
                                    <span class="text-slate-500 dark:text-zinc-400">👁️ {{ number_format($article->views) }}</span>
                                    <span class="text-slate-500 dark:text-zinc-400">❤️ {{ $article->recent_likes }}</span>
                                    <span class="text-indigo-600 dark:text-indigo-400 font-bold">Skor: {{ number_format($article->trending_score, 1) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center border border-dashed border-slate-200 dark:border-zinc-800 rounded-lg">
                        <p class="text-sm text-slate-400">Belum ada artikel trending minggu ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Third Row: Popular Articles Table + Category Distribution --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-5 shadow-xs">
            <h3 class="text-md font-bold text-slate-900 dark:text-zinc-50 mb-4">📊 Artikel Terpopuler (Top 5 Views)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-zinc-800 text-xs font-semibold text-slate-400 uppercase">
                            <th class="py-3 px-2">#</th>
                            <th class="py-3 px-2">Judul Artikel</th>
                            <th class="py-3 px-2">Kategori</th>
                            <th class="py-3 px-2">Penulis</th>
                            <th class="py-3 px-2 text-right">Views</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800 text-sm">
                        @forelse($popularArticles as $idx => $art)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                <td class="py-3 px-2 text-slate-400 dark:text-zinc-500 font-medium">{{ $idx + 1 }}</td>
                                <td class="py-3 px-2 font-medium text-slate-800 dark:text-zinc-200">
                                    <div class="truncate max-w-xs md:max-w-md">{{ $art->title }}</div>
                                </td>
                                <td class="py-3 px-2">
                                    <span class="text-xs px-2 py-1 rounded-md bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 font-medium">
                                        {{ $art->category->name }}
                                    </span>
                                </td>
                                <td class="py-3 px-2 text-slate-500 dark:text-zinc-400">{{ $art->user->name }}</td>
                                <td class="py-3 px-2 text-right font-bold text-slate-900 dark:text-zinc-100">{{ number_format($art->views) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-slate-400">Belum ada data artikel publik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Category Distribution --}}
        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl p-5 shadow-xs">
            <h3 class="text-md font-bold text-slate-900 dark:text-zinc-50 mb-4">📊 Distribusi Kategori</h3>
            <div class="space-y-4">
                @forelse($categories as $cat)
                    <div class="space-y-1">
                        <div class="flex justify-between text-sm font-medium">
                            <span class="text-slate-700 dark:text-zinc-300">{{ $cat->name }}</span>
                            <span class="text-slate-900 dark:text-zinc-100 font-bold">{{ $cat->articles_count }} Artikel</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-zinc-800 h-2 rounded-full overflow-hidden">
                            @php
                                $percentage = $stats['total_articles'] > 0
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

    {{-- Pending Comments Summary --}}
    @if ($stats['pending_comments'] > 0)
        <div class="bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-900/50 rounded-xl p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-xl">💬</span>
                <div>
                    <p class="text-sm font-semibold text-amber-800 dark:text-amber-200">{{ $stats['pending_comments'] }} Komentar Pending</p>
                    <p class="text-xs text-amber-600 dark:text-amber-400">Menunggu moderasi admin.</p>
                </div>
            </div>
            <a href="{{ route('admin.comments') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg transition">Moderasi →</a>
        </div>
    @endif

    {{-- Recent Comments --}}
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
                                <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $comm->article->title }}</span>
                            </p>
                            <p class="text-sm text-slate-600 dark:text-zinc-400 italic truncate max-w-2xl">"{{ $comm->content }}"</p>
                        </div>
                    </div>
                    <div class="shrink-0 flex items-center space-x-2">
                        <span class="text-xs text-slate-400">{{ $comm->created_at->diffForHumans() }}</span>
                        @if ($comm->is_approved)
                            <span class="px-2 py-0.5 text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 rounded-md">Tayang</span>
                        @else
                            <span class="px-2 py-0.5 text-xs font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 rounded-md">Pending</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-center text-slate-400 py-4 text-sm">Belum ada aktivitas komentar.</p>
            @endforelse
        </div>
    </div>
</div>
