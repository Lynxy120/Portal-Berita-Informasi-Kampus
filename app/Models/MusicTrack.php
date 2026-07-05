<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MusicTrack extends Model
{
    use HasFactory;

    protected $fillable = ['spotify_track_id', 'title', 'artist', 'preview_url'];

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
