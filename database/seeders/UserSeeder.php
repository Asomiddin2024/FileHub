<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['login' => 'admin'],
            [
                'name' => 'Admin',
                'email' => null,
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
        User::updateOrCreate(
            ['login' => 'user'],
            [
                'name' => 'User',
                'email' => null,
                'password' => Hash::make('user'),
                'role' => 'user',
                'is_active' => true,
            ]
        );
    }
}
