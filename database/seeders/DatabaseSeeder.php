<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // <--- Tambahkan ini

 class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Ibnu Salam',
            'email' => 'ibnusalam@gmail.com',
            'password' => Hash::make('ibnu123'),
        ]);
    }
}
