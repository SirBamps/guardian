<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Medicine;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TestDataSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@pharmacy.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_logged_in' => false
        ]);

        // Create Staff Users
        User::create([
            'name' => 'John Staff',
            'email' => 'john@pharmacy.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'is_logged_in' => false
        ]);

        User::create([
            'name' => 'Jane Store Manager',
            'email' => 'jane@pharmacy.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'is_logged_in' => false
        ]);

        // Create Sample Medicines
        $medicines = [
            [
                'name' => 'Paracetamol 500mg',
                'type' => 'Painkiller',
                'batch_number' => 'PARA-001-2024',
                'quantity' => 150,
                'unit_price' => 5.50,
                'expiry_date' => now()->addDays(35),
                'manufacturer' => 'HealthCare Ltd',
                'store_number' => 'ST-001',
                'shelf_number' => 'A-001'
            ],
            [
                'name' => 'Ibuprofen 400mg',
                'type' => 'Painkiller',
                'batch_number' => 'IBU-002-2024',
                'quantity' => 200,
                'unit_price' => 7.00,
                'expiry_date' => now()->addDays(60),
                'manufacturer' => 'Swift Pharma',
                'store_number' => 'ST-001',
                'shelf_number' => 'A-002'
            ],
            [
                'name' => 'Amoxicillin 500mg',
                'type' => 'Antibiotic',
                'batch_number' => 'AMX-003-2024',
                'quantity' => 100,
                'unit_price' => 12.00,
                'expiry_date' => now()->addDays(20),
                'manufacturer' => 'MediCare Co',
                'store_number' => 'ST-001',
                'shelf_number' => 'B-001'
            ],
            [
                'name' => 'Vitamin C 1000mg',
                'type' => 'Vitamin',
                'batch_number' => 'VIT-004-2024',
                'quantity' => 300,
                'unit_price' => 3.50,
                'expiry_date' => now()->addDays(120),
                'manufacturer' => 'Natural Health',
                'store_number' => 'ST-002',
                'shelf_number' => 'C-001'
            ],
            [
                'name' => 'Metformin 500mg',
                'type' => 'Diabetes',
                'batch_number' => 'MET-005-2024',
                'quantity' => 75,
                'unit_price' => 8.25,
                'expiry_date' => now()->addDays(8),
                'manufacturer' => 'DiabeticCare',
                'store_number' => 'ST-002',
                'shelf_number' => 'D-001'
            ],
            [
                'name' => 'Lisinopril 10mg',
                'type' => 'Blood Pressure',
                'batch_number' => 'LIS-006-2024',
                'quantity' => 50,
                'unit_price' => 6.75,
                'expiry_date' => now()->subDays(5),
                'manufacturer' => 'CardiaHealth',
                'store_number' => 'ST-002',
                'shelf_number' => 'E-001'
            ]
        ];

        foreach ($medicines as $medicine) {
            Medicine::create(array_merge([
                'id' => (string) Str::uuid(),
            ], $medicine));
        }

        $this->command->info('Test data created successfully!');
    }
}
