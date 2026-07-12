<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsletterSubscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function toggle(User $user): bool
    {
        $existing = static::where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();

            return false;
        }

        static::create(['user_id' => $user->id]);

        return true;
    }

    public static function isSubscribed(User $user): bool
    {
        return static::where('user_id', $user->id)->exists();
    }
}
