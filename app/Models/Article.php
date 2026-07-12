<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'music_track_id',
        'title',
        'slug',
        'content',
        'excerpt',
        'thumbnail',
        'views',
        'is_featured',
        'status',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });

        static::updating(function ($article) {
            if ($article->isDirty('title') && ! $article->isDirty('slug')) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function musicTrack()
    {
        return $this->belongsTo(MusicTrack::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments()
    {
        return $this->hasMany(ArticleComment::class)->where('is_approved', true);
    }

    public function allComments()
    {
        return $this->hasMany(ArticleComment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(ArticleLike::class);
    }

    public function likedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'article_likes')->withTimestamps();
    }

    public function pageViews(): HasMany
    {
        return $this->hasMany(PageView::class);
    }

    public function subscribers(): HasManyThrough
    {
        return $this->hasManyThrough(
            NewsletterSubscriber::class,
            Category::class,
            'id',       // categories.id
            'user_id',  // newsletter_subscribers.user_id
            'category_id', // articles.category_id
            'id'        // categories.id (via article's category)
        );
    }

    public function getLikesCountAttribute(): int
    {
        return $this->likes()->count();
    }

    public function getSubscribersCountAttribute(): int
    {
        return $this->subscribers()->distinct('user_id')->count();
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    public function getExcerptAttribute($value)
    {
        return $value ?? Str::limit(strip_tags($this->content), 150);
    }

    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail ? asset('storage/'.$this->thumbnail) : null;
    }
}
