<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();

        $user->loadCount('articles', 'likedArticles');

        $likedArticles = $user->likedArticles()
            ->with(['category', 'user', 'tags'])
            ->published()
            ->latest('article_likes.created_at')
            ->take(20)
            ->get();

        $notifications = $user->notifications()
            ->latest()
            ->take(20)
            ->get()
            ->map(fn ($notification) => [
                'id' => $notification->id,
                'type' => class_basename($notification->type),
                'data' => $notification->data,
                'is_read' => $notification->read_at !== null,
                'read_at' => $notification->read_at?->toISOString(),
                'created_at' => $notification->created_at->toISOString(),
            ]);

        $unreadCount = $user->notifications()->whereNull('read_at')->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name),
                'role' => $user->role,
                'joined_at' => $user->created_at->toISOString(),
                'articles_count' => $user->articles_count,
                'liked_articles_count' => $user->liked_articles_count,
                'liked_articles' => ArticleResource::collection($likedArticles),
                'notifications' => $notifications,
                'unread_notifications_count' => $unreadCount,
            ],
        ]);
    }

    public function markNotificationRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->first();

        if (! $notification) {
            return response()->json([
                'status' => 'error',
                'message' => 'Notifikasi tidak ditemukan.',
            ], 404);
        }

        if (is_null($notification->read_at)) {
            $notification->update(['read_at' => now()]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Notifikasi ditandai sudah dibaca.',
        ]);
    }

    public function markAllNotificationsRead(Request $request): JsonResponse
    {
        $request->user()
            ->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'status' => 'success',
            'message' => 'Semua notifikasi ditandai sudah dibaca.',
        ]);
    }
}
