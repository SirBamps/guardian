<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Medicine;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class QuickTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create test user if doesn't exist
        if (User::where('email', 'test@example.com')->doesntExist()) {
            User::create([
                'name' => 'Test Admin',
                'email' => 'test@example.com',
                'phone' => '1234567890',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'is_logged_in' => 1
            ]);
            echo "Created test user\n";
        }
        
        // Create test medicines
        if (Medicine::where('id', 'MED-0001')->doesntExist()) {
            // Critical medicine (expiring in 5 days)
            Medicine::create([
                'id' => 'MED-0001',
                'name' => 'Paracetamol 500mg',
                'type' => 'Tablet',
                'batch_number' => 'BATCH001',
                'quantity' => 50,
                'unit_price' => 5.00,
                'expiry_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
                'manufacturer' => 'TestMfg Co',
                'store_number' => 'STORE-A',
                'shelf_number' => 'SHELF-01',
                'is_resolved' => 0
            ]);
            
            // Warning medicine (expiring in 15 days)
            Medicine::create([
                'id' => 'MED-0002',
                'name' => 'Ibuprofen 200mg',
                'type' => 'Tablet',
                'batch_number' => 'BATCH002',
                'quantity' => 30,
                'unit_price' => 3.00,
                'expiry_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
                'manufacturer' => 'TestMfg Co',
                'store_number' => 'STORE-A',
                'shelf_number' => 'SHELF-02',
                'is_resolved' => 0
            ]);
            
            // Expired medicine
            Medicine::create([
                'id' => 'MED-0003',
                'name' => 'Aspirin 100mg',
                'type' => 'Tablet',
                'batch_number' => 'BATCH003',
                'quantity' => 20,
                'unit_price' => 2.00,
                'expiry_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'manufacturer' => 'TestMfg Co',
                'store_number' => 'STORE-A',
                'shelf_number' => 'SHELF-03',
                'is_resolved' => 0
            ]);
            
            // Safe medicine (expiring in 60 days)
            Medicine::create([
                'id' => 'MED-0004',
                'name' => 'Vitamin C 1000mg',
                'type' => 'Tablet',
                'batch_number' => 'BATCH004',
                'quantity' => 100,
                'unit_price' => 4.50,
                'expiry_date' => Carbon::now()->addDays(60)->format('Y-m-d'),
                'manufacturer' => 'TestMfg Co',
                'store_number' => 'STORE-A',
                'shelf_number' => 'SHELF-04',
                'is_resolved' => 0
            ]);
            
            echo "Created test medicines\n";
        }
    }
}
