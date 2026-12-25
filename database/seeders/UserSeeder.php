<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => 'admin123', 'role' => 'admin'],
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            ['name' => 'Mahasiswa', 'password' => 'user123', 'role' => 'user'],
        );

        User::factory()->create([
            'name' => 'Operator',
            'email' => 'operator@example.com',
            'password' => 'operator123',
            'role' => 'operator',
        ]);
    }
}