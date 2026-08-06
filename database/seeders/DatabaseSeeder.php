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
        $password = env('SEED_ADMIN_PASSWORD');
        if (! $password) {
            throw new \RuntimeException('Set SEED_ADMIN_PASSWORD in .env before running db:seed.');
        }

        User::updateOrCreate(
            ['username' => env('SEED_ADMIN_USERNAME', 'admin')],
            [
                'nama' => env('SEED_ADMIN_NAME', 'Administrator'),
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

    }
}
