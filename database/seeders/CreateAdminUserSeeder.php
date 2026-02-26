<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUserSeeder extends Seeder
{
    public function run()
    {
        // Delete existing admin user if it exists
        User::where('email', 'admin@pharmacy.com')->delete();
        
        // Create fresh admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@pharmacy.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_logged_in' => false
        ]);

        // Delete and recreate staff users
        User::where('email', 'john@pharmacy.com')->delete();
        User::where('email', 'jane@pharmacy.com')->delete();
        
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

        echo "✅ Admin and staff users created successfully!\n";
        echo "Admin Email: admin@pharmacy.com\n";
        echo "Admin Password: password123\n";
    }
}
