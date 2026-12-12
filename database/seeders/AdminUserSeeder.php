<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@appstore.test',
        ]);

        $admin->forceFill([
            'name' => 'Administrator',
            'password' => Hash::make('Admin12345!'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();

        $user = User::firstOrNew([
            'email' => 'user@appstore.test',
        ]);

        $user->forceFill([
            'name' => 'Demo User',
            'password' => Hash::make('User12345!'),
            'role' => 'user',
            'email_verified_at' => now(),
        ])->save();
    }
}
