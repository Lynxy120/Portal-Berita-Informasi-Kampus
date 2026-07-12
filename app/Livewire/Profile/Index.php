<?php

namespace App\Livewire\Profile;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('My Profile')]
class Index extends Component
{
    public string $activeTab = 'profile';

    public string $name = '';

    public string $email = '';

    protected function rules(): array
    {
        $user = Auth::user();

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,'.$user->id,
            ],
        ];
    }

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function updateProfile(): void
    {
        $validated = $this->validate();

        $user = Auth::user();
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated');
    }

    public function markNotificationRead(string $notificationId): void
    {
        $notification = Auth::user()
            ->notifications()
            ->where('id', $notificationId)
            ->first();

        if ($notification) {
            $notification->update(['read_at' => now()]);

            $this->redirect($notification->data['url'] ?? route('home'));
        }
    }

    public function markAllNotificationsRead(): void
    {
        Auth::user()
            ->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function render()
    {
        $user = Auth::user();
        $user->loadCount('articles', 'likedArticles');

        $likedArticles = $user->likedArticles()
            ->with(['category', 'user'])
            ->published()
            ->latest('article_likes.created_at')
            ->paginate(6, ['*'], 'likedPage');

        $notifications = $user->notifications()
            ->latest()
            ->paginate(10, ['*'], 'notifPage');

        $unreadCount = $user->notifications()->whereNull('read_at')->count();

        return view('livewire.profile.index', [
            'user' => $user,
            'likedArticles' => $likedArticles,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ])->layout('layouts.app');
    }
}
