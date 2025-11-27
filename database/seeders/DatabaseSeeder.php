<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@urbanlegenddb.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Test User',
            'email' => 'user@urbanlegenddb.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $this->call(CategorySeeder::class);
        $this->call(LegendSeeder::class);
    }
}
