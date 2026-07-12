<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MusicTrackResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        if (! $this->resource) {
            return [];
        }

        return [
            'id' => $this->id,
            'spotify_track_id' => $this->spotify_track_id,
            'title' => $this->title,
            'artist' => $this->artist,
            'preview_url' => $this->preview_url,
        ];
    }
}
