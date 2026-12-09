<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('role', 'admin')->exists()) {
            return;
        }

        $password = $this->command->secret('Podaj hasło pierwszego administratora:');

        User::create([
            'first_name' => 'Administrator',
            'last_name' => 'Systemu',
            'email' => 'admin@example.com',
            'password' => Hash::make($password),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}