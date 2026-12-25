<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['login' => 'superadmin'],
            [
                'name' => 'Super Admin',
                'email' => null,
                'password' => Hash::make('superadmin'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );
    }
}
