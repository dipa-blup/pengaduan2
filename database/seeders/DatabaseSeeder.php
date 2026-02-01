<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'nisn' => '000000000001',
            'name' => 'Administrator',
            'email' => 'admin@sekolah.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'kelas' => null,
        ]);

        // Create sample siswa
        User::create([
            'nisn' => '123456789012',
            'name' => 'Budi Santoso',
            'email' => 'budi@sekolah.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'kelas' => 'XII-A',
        ]);

        // Create multiple users using factory
        User::factory()->count(10)->siswa()->create();
        User::factory()->count(2)->admin()->create();
    }
}