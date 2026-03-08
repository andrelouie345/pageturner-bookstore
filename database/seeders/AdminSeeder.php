<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Seed the database with admin user for testing
     */
    public function run(): void
    {
        // Create verified admin user for testing
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@pageturner.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(), // Verified
        ]);

        // Create verified demo customer
        $customer = User::create([
            'name' => 'Demo Customer',
            'email' => 'customer@pageturner.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'email_verified_at' => now(), // Verified
        ]);

        // Create unverified customer to test email verification flow
        User::create([
            'name' => 'Unverified User',
            'email' => 'unverified@pageturner.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'email_verified_at' => null, // Not verified
        ]);
    }
}
