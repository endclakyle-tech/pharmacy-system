<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin if not exists
        if (!User::where('email', 'admin@pharmacy.com')->exists()) {
            User::create([
                'name'     => 'Pharmacy Admin',
                'email'    => 'admin@pharmacy.com',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]);
        }
    }
}
