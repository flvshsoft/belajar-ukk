<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Create regular user
        User::factory()->create([
            'name' => 'user',
            'email' => 'user@example.com',
            'password' => 'password',
            'role' => 'user',
        ]);

        // Create additional test users
        User::factory(5)->create([
            'role' => 'user',
        ]);
    }
}
