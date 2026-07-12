<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Editor 1',
            'email' => 'editor@campusnews.com',
            'role' => 'editor',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Mahasiswa Reader',
            'email' => 'reader@campusnews.com',
            'role' => 'reader',
            'password' => Hash::make('password'),
        ]);
    }
}
