<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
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
                Log::error('Spotify Auth Failed: '.$response->body());

                return null;
            }

            return $response->json('access_token');
        });
    }

    /**
     * Mencari lagu berdasarkan kata kunci dan menyaring yang memiliki preview_url.
     *
     * Returns mock data for development. Replace with real Spotify API integration
     * by uncommenting the real implementation below and removing the mock.
     */
    public function searchTracks(string $query): array
    {
        if (blank($query)) {
            return [];
        }

        // Kita buat data tiruan seolah-olah ini hasil pencarian dari Spotify
        return [
            [
                'spotify_track_id' => 'mock_track_01',
                'title' => 'Evaluasi (Simulasi: '.ucfirst($query).')',
                'artist' => 'Hindia',
                // Menggunakan link MP3 publik gratis untuk menguji fungsionalitas audio player HTML5
                'preview_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'album_art' => 'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=150&auto=format&fit=crop',
            ],
            [
                'spotify_track_id' => 'mock_track_02',
                'title' => 'Dan... (Simulasi: '.ucfirst($query).')',
                'artist' => 'Sheila On 7',
                'preview_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
                'album_art' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=150&auto=format&fit=crop',
            ],
            [
                'spotify_track_id' => 'mock_track_03',
                'title' => 'Untungnya, Bumi Berputar (Simulasi: '.ucfirst($query).')',
                'artist' => 'Nadin Amizah',
                'preview_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
                'album_art' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=150&auto=format&fit=crop',
            ],
        ];
    }
}
