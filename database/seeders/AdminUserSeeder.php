<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@citycare-demo.in'],
            [
                'name' => 'Rajesh Kumar (Store Admin)',
                'password' => Hash::make('CityCare@2026'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
