<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Medicine;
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

        // Seed medicines inventory
        $medicines = [
            ['name' => 'Amoxicillin 500mg',     'stock' => 100, 'price' => 5.00],
            ['name' => 'Paracetamol 500mg',      'stock' => 200, 'price' => 2.00],
            ['name' => 'Ibuprofen 400mg',        'stock' => 150, 'price' => 3.50],
            ['name' => 'Cetirizine 10mg',        'stock' => 80,  'price' => 4.00],
            ['name' => 'Metformin 500mg',        'stock' => 120, 'price' => 6.00],
            ['name' => 'Amlodipine 5mg',         'stock' => 90,  'price' => 8.00],
            ['name' => 'Omeprazole 20mg',        'stock' => 110, 'price' => 7.00],
            ['name' => 'Azithromycin 500mg',     'stock' => 60,  'price' => 12.00],
            ['name' => 'Losartan 50mg',          'stock' => 75,  'price' => 9.00],
            ['name' => 'Salbutamol Inhaler',     'stock' => 30,  'price' => 25.00],
            ['name' => 'Vitamin C 500mg',        'stock' => 300, 'price' => 1.50],
            ['name' => 'Mefenamic Acid 500mg',   'stock' => 130, 'price' => 4.50],
            ['name' => 'Loperamide 2mg',         'stock' => 50,  'price' => 3.00],
            ['name' => 'Atorvastatin 20mg',      'stock' => 85,  'price' => 11.00],
            ['name' => 'Clonazepam 0.5mg',       'stock' => 40,  'price' => 15.00],
        ];

        foreach ($medicines as $med) {
            if (!Medicine::where('name', $med['name'])->exists()) {
                Medicine::create($med);
            }
        }
    }
}
