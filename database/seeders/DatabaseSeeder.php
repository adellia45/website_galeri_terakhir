<?php

namespace Database\Seeders;

// Jangan lupa import model User dan Facade Hash
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // HAPUS USER LAMA JIKA ADA (opsional, untuk mencegah duplikat)
        // User::where('email', 'admin@admin.com')->delete();

        // BUAT USER BARU
        User::create([
            'name' => 'Admin SMKN 4',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'), // passwordnya adalah "password"
        ]);
    }
}