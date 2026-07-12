<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class GoogleAuthService
{
    /**
     * @param  array{id: string, email: string, name: string, avatar: ?string}  $googlePayload
     */
    public function findOrCreateReader(array $googlePayload): User
    {
        $user = User::firstOrCreate(
            ['email' => $googlePayload['email']],
            [
                'name' => $googlePayload['name'],
                'google_id' => $googlePayload['id'],
                'avatar' => $googlePayload['avatar'],
                'role' => 'reader',
                'password' => bcrypt(Str::random(24)),
            ]
        );

        if (empty($user->google_id)) {
            $user->update([
                'google_id' => $googlePayload['id'],
                'avatar' => $user->avatar ?? $googlePayload['avatar'],
            ]);
        }

        return $user;
    }

    /**
     * Menerbitkan Sanctum token untuk satu device, menggantikan token lama
     * dengan nama device yang sama supaya tidak menumpuk token basi di DB.
     */
    public function issueTokenForDevice(User $user, string $deviceName): string
    {
        $user->tokens()->where('name', $deviceName)->delete();

        return $user->createToken($deviceName)->plainTextToken;
    }
}
