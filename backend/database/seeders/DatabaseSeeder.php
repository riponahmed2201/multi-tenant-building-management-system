<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Building;
use App\Models\Flat;
use App\Models\BillCategory;
use App\Models\Bill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Use Hash facade

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Owner 1
        $owner1 = User::create([
            'name' => 'House Owner 1',
            'email' => 'owner1@test.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Owner 2 (for isolation test)
        $owner2 = User::create([
            'name' => 'House Owner 2',
            'email' => 'owner2@test.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Building for Owner 1
        $building1 = Building::create([
            'name' => 'Sunset Apartments',
            'address' => '123 Sunset Blvd',
            'owner_id' => $owner1->id,
        ]);

        // Tenant for Owner 1
        $tenant1 = User::create([
            'name' => 'Tenant 1',
            'email' => 'tenant1@test.com',
            'password' => Hash::make('password'),
            'role' => 'tenant',
            'owner_id' => $owner1->id,
        ]);

        // Flat
        $flat1 = Flat::create([
            'building_id' => $building1->id,
            'number' => '101',
            'tenant_id' => $tenant1->id,
        ]);

        // Bill Category
        $cat1 = BillCategory::create([
            'name' => 'Rent',
            'owner_id' => $owner1->id,
        ]);

        // Bill
        Bill::create([
            'flat_id' => $flat1->id,
            'bill_category_id' => $cat1->id,
            'amount' => 1200.00,
            'month' => 'January',
            'year' => 2024,
            'status' => 'pending',
        ]);
    }
}
