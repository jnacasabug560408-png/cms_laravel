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
        // This runs your CategorySeeder (which finished successfully!)
        $this->call(CategorySeeder::class);

        // FIX: Change 'name' to 'username' and add 'role'
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'username' => 'TestAdmin', 
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );
    }
}