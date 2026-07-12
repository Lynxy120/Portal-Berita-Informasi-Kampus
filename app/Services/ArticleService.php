<?php

namespace App\Services;

use App\Jobs\IncrementArticleViewsJob;
use App\Models\Article;
use App\Models\Category;
use App\Models\MusicTrack;
use App\Models\Tag;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleService
{
    private const CATEGORIES_CACHE_KEY = 'categories.with_published_count';

    private const TAGS_CACHE_KEY = 'tags.with_articles';

    private const CACHE_TTL_SECONDS = 300;

    /**
     * Base query untuk artikel publik (published) dengan eager loading lengkap
     * agar terhindar dari N+1 saat relasi diakses di view/resource.
     */
    public function publishedQuery(): Builder
    {
        return Article::query()
            ->select(['id', 'user_id', 'category_id', 'music_track_id', 'title', 'slug', 'excerpt', 'content', 'thumbnail', 'views', 'is_featured', 'status', 'published_at', 'created_at'])
            ->with(['category:id,name,slug', 'user:id,name,avatar', 'tags:id,name,slug', 'musicTrack'])
            ->published();
    }

    /**
     * Listing publik dengan cursor pagination — jauh lebih ringan untuk server
     * dibanding offset pagination ketika data artikel sudah besar, karena tidak
     * perlu menghitung OFFSET dan tetap memakai index (status, published_at).
     */
    public function listPublished(?string $search, ?int $categoryId, int $perPage = 10): CursorPaginator
    {
        $query = $this->publishedQuery();

        $this->applySearch($query, $search);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return $query->orderByDesc('published_at')->cursorPaginate($perPage);
    }

    public function listFeatured(int $limit = 3): Collection
    {
        return $this->publishedQuery()
            ->where('is_featured', true)
            ->orderByDesc('published_at')
            ->take($limit)
            ->get();
    }

    /**
     * Query untuk halaman mading publik (welcome), termasuk filter tag.
     * Tetap pakai length-aware paginate karena butuh link nomor halaman di UI.
     */
    public function listForHomepage(?string $search, ?int $categoryId, ?string $tagSlug, int $perPage = 9): LengthAwarePaginator
    {
        $query = $this->publishedQuery();

        $this->applySearch($query, $search);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($tagSlug) {
            $query->whereHas('tags', fn (Builder $q) => $q->where('slug', $tagSlug));
        }

        return $query->orderByDesc('published_at')->paginate($perPage)->withQueryString();
    }

    public function findPublishedBySlug(string $slug): ?Article
    {
        return $this->publishedQuery()
            ->with(['comments' => fn ($q) => $q->with('user:id,name,avatar')->latest()])
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Menambah views secara asinkron lewat queue supaya request pembaca tidak
     * menunggu write lock pada baris artikel (mengurangi latensi endpoint).
     */
    public function recordView(Article $article): void
    {
        IncrementArticleViewsJob::dispatch($article->id);
    }

    /**
     * Daftar kategori untuk sidebar/filter, di-cache karena datanya jarang
     * berubah namun dibaca di hampir setiap request publik.
     */
    public function cachedCategoriesWithPublishedCount(): Collection
    {
        return Cache::remember(self::CATEGORIES_CACHE_KEY, self::CACHE_TTL_SECONDS, function () {
            return Category::withCount(['articles' => fn (Builder $q) => $q->published()])->get();
        });
    }

    public function cachedPopularTags(int $limit = 12): Collection
    {
        return Cache::remember(self::TAGS_CACHE_KEY.".{$limit}", self::CACHE_TTL_SECONDS, function () use ($limit) {
            return Tag::has('articles')->take($limit)->get();
        });
    }

    public static function forgetTaxonomyCaches(): void
    {
        Cache::forget(self::CATEGORIES_CACHE_KEY);
        Cache::forget(self::TAGS_CACHE_KEY.'.12');
    }

    /**
     * Query admin (Livewire Index) dengan scoping kepemilikan editor.
     */
    public function adminQuery(?string $search, ?string $status, ?int $ownerId): Builder
    {
        $query = Article::query()->with(['user:id,name', 'category:id,name', 'tags:id,name']);

        $this->applySearch($query, $search);

        if ($status) {
            $query->where('status', $status);
        }

        if ($ownerId) {
            $query->where('user_id', $ownerId);
        }

        return $query;
    }

    /**
     * Simpan artikel baru/ubah, termasuk upload thumbnail, resolve music track,
     * dan sinkronisasi tag. Dipindahkan dari Livewire Form supaya component
     * hanya bertanggung jawab pada state UI (Single Responsibility Principle).
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $tagNames
     */
    public function save(?Article $article, array $data, ?array $selectedTrack, array $tagNames, mixed $thumbnailUpload, ?string $currentThumbnailPath): Article
    {
        $data['thumbnail'] = $this->resolveThumbnailPath($thumbnailUpload, $currentThumbnailPath);
        $data['music_track_id'] = $this->resolveMusicTrackId($selectedTrack);

        if ($data['status'] === 'published' && ! $article?->published_at) {
            $data['published_at'] = now();
        }

        $article = $article
            ? tap($article)->update($data)
            : Article::create($data);

        $article->tags()->sync($this->resolveTagIds($tagNames));

        self::forgetTaxonomyCaches();
        DashboardService::forget();

        return $article;
    }

    public function delete(Article $article): void
    {
        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        DashboardService::forget();
    }

    public function changeStatus(Article $article, string $status): Article
    {
        $article->status = $status;

        if ($status === 'published' && empty($article->published_at)) {
            $article->published_at = now();
        }

        $article->save();

        DashboardService::forget();

        return $article;
    }

    private function applySearch(Builder $query, ?string $search): void
    {
        if (blank($search)) {
            return;
        }

        // MATCH ... AGAINST memakai FULLTEXT index (lihat migration terkait),
        // jauh lebih murah daripada LIKE '%term%' yang selalu full table scan.
        $query->whereFullText(['title', 'content'], $search);
    }

    private function resolveThumbnailPath(mixed $thumbnailUpload, ?string $currentThumbnailPath): ?string
    {
        if (! $thumbnailUpload) {
            return $currentThumbnailPath;
        }

        if ($currentThumbnailPath && Storage::disk('public')->exists($currentThumbnailPath)) {
            Storage::disk('public')->delete($currentThumbnailPath);
        }

        return $thumbnailUpload->store('thumbnails', 'public');
    }

    private function resolveMusicTrackId(?array $selectedTrack): ?int
    {
        if (! $selectedTrack) {
            return null;
        }

        return MusicTrack::firstOrCreate(
            ['spotify_track_id' => $selectedTrack['spotify_track_id']],
            [
                'title' => $selectedTrack['title'],
                'artist' => $selectedTrack['artist'],
                'preview_url' => $selectedTrack['preview_url'],
            ]
        )->id;
    }

    /**
     * @param  array<int, string>  $tagNames
     * @return array<int, int>
     */
    private function resolveTagIds(array $tagNames): array
    {
        return collect($tagNames)
            ->map(fn (string $name) => trim($name))
            ->filter()
            ->map(fn (string $name) => Tag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            )->id)
            ->values()
            ->all();
    }
}
