<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();

        $user->loadCount('articles', 'likedArticles');

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name),
                'role' => $user->role,
                'articles_count' => $user->articles_count,
                'liked_articles_count' => $user->liked_articles_count,
                'notifications' => $user->notifications()
                    ->latest()
                    ->take(20)
                    ->get()
                    ->map(fn ($notification) => [
                        'id' => $notification->id,
                        'type' => class_basename($notification->type),
                        'data' => $notification->data,
                        'read_at' => $notification->read_at?->toISOString(),
                        'created_at' => $notification->created_at->toISOString(),
                    ]),
            ],
        ]);
    }
}
