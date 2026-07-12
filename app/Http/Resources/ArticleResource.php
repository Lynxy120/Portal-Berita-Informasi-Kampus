<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'thumbnail_url' => $this->thumbnail ? asset('storage/'.$this->thumbnail) : 'https://placehold.co/600x400/png?text=No+Image',
            'views' => (int) $this->views,
            'likes_count' => $this->likes()->count(),
            'is_liked' => $request->user()?->hasLikedArticle($this->resource) ?? false,
            'is_featured' => (bool) $this->is_featured,
            'published_at' => $this->published_at ? $this->published_at->toISOString() : null,
            'category' => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
            ],
            'author' => [
                'name' => $this->user?->name,
                'avatar' => $this->user?->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($this->user?->name),
            ],
            'tags' => $this->tags->map(fn ($tag) => [
                'id' => $tag->id,
                'name' => $tag->name,
            ]),
            'music_track' => new MusicTrackResource($this->musicTrack),
        ];
    }
}
