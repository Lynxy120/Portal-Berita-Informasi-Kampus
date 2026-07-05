<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SpotifyService
{
    private string $clientId;
    private string $clientSecret;

    public function __construct()
    {
        $this->clientId = config('services.spotify.client_id') ?? '';
        $this->clientSecret = config('services.spotify.client_secret') ?? '';
    }

    /**
     * Mendapatkan Access Token dari Spotify via Cache.
     */
    private function getAccessToken(): ?string
    {
        return Cache::remember('spotify_access_token', 3300, function () {
            $response = Http::asForm()
                ->withBasicAuth($this->clientId, $this->clientSecret)
                ->post('https://accounts.spotify.com/api/token', [
                    'grant_type' => 'client_credentials',
                ]);

            if ($response->failed()) {
                Log::error('Spotify Auth Failed: ' . $response->body());
                return null;
            }

            return $response->json('access_token');
        });
    }

    /**
     * Mencari lagu berdasarkan kata kunci dan menyaring yang memiliki preview_url.
     */
    // public function searchTracks(string $query): array
    // {
    //     if (blank($query)) {
    //         return [];
    //     }

    //     $token = $this->getAccessToken();
    //     if (!$token) {
    //         return [];
    //     }

    //     $response = Http::withToken($token)
    //         ->get('https://api.spotify.com/v1/search', [
    //             'q' => $query,
    //             'type' => 'track',
    //             'limit' => 15, // Ambil sedikit lebih banyak untuk kompensasi filter preview_url
    //         ]);

    //     if ($response->failed()) {
    //         Log::error('Spotify Search Failed: ' . $response->body());
    //         return [];
    //     }

    //     $tracks = $response->json('tracks.items') ?? [];

    //     return collect($tracks)
    //         ->map(function (array $track) {
    //             return [
    //                 'spotify_track_id' => $track['id'],
    //                 'title' => $track['name'],
    //                 'artist' => collect($track['artists'])->pluck('name')->implode(', '),
    //                 'preview_url' => $track['preview_url'],
    //                 'album_art' => $track['album']['images'][0]['url'] ?? null,
    //             ];
    //         })
    //         // CRITICAL: Saring hanya track yang memiliki pratinjau audio 30 detik
    //         ->filter(fn(array $track) => !empty($track['preview_url']))
    //         ->values()
    //         ->take(5) // Kembalikan maksimal 5 hasil terbaik yang valid
    //         ->all();
    // }

    public function searchTracks(string $query): array
    {
        if (blank($query)) {
            return [];
        }

        // Kita buat data tiruan seolah-olah ini hasil pencarian dari Spotify
        return [
            [
                'spotify_track_id' => 'mock_track_01',
                'title' => 'Evaluasi (Simulasi: ' . ucfirst($query) . ')',
                'artist' => 'Hindia',
                // Menggunakan link MP3 publik gratis untuk menguji fungsionalitas audio player HTML5
                'preview_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'album_art' => 'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=150&auto=format&fit=crop',
            ],
            [
                'spotify_track_id' => 'mock_track_02',
                'title' => 'Dan... (Simulasi: ' . ucfirst($query) . ')',
                'artist' => 'Sheila On 7',
                'preview_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
                'album_art' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=150&auto=format&fit=crop',
            ],
            [
                'spotify_track_id' => 'mock_track_03',
                'title' => 'Untungnya, Bumi Berputar (Simulasi: ' . ucfirst($query) . ')',
                'artist' => 'Nadin Amizah',
                'preview_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
                'album_art' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=150&auto=format&fit=crop',
            ]
        ];
    }
}
