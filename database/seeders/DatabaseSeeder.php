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
     * Menjalankan seeder utama aplikasi Pustakafilm (Admin, User, Film, dan Artikel).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pustakafilm.com'],
            [
                'name' => 'Muhamad Yusuf Darmawan',
                'password' => Hash::make('admin'),
                'phone' => '081234567890',
                'address' => 'Pamulang, Tangerang Selatan',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@pustakafilm.com'],
            [
                'name' => 'Pengguna Pustakafilm',
                'password' => Hash::make('user'),
                'phone' => '089876543210',
                'address' => 'Jakarta Selatan',
                'role' => 'user',
            ]
        );

        $this->call([
            FilmSeeder::class,
            ArtikelSeeder::class,
        ]);
    }
}
