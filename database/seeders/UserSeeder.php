<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'justindanielclark@gmail.com'], // use email to prevent duplicates
            [
                'id' => (string) \Illuminate\Support\Str::uuid(), // generate new UUID
                'name' => 'Justin Clark',
                'email_verified_at' => null,
                'password' => '$2y$12$ZHDRKJl1A9efc.xRStVf1u3yydcSu6l0OTOT56Qu8EPJmZw91rUjq', // copy hashed password
                'remember_token' => null,
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'created_at' => '2025-12-14 18:35:28',
                'updated_at' => '2025-12-14 18:35:28',
            ]
        );
    }
}
