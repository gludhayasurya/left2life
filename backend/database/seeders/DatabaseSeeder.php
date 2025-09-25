<?php

namespace Database\Seeders;

use App\Models\{User, Organization, FoodDonation};
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@left2life.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $donor1 = User::factory()->create([
            'name' => 'Donor One',
            'email' => 'donor1@left2life.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_DONOR,
        ]);

        $donor2 = User::factory()->create([
            'name' => 'Donor Two',
            'email' => 'donor2@left2life.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_DONOR,
        ]);

        $receiver1 = User::factory()->create([
            'name' => 'Receiver One',
            'email' => 'receiver1@left2life.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_RECEIVER,
        ]);

        $receiver2 = User::factory()->create([
            'name' => 'Receiver Two',
            'email' => 'receiver2@left2life.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_RECEIVER,
        ]);

        $org1 = Organization::create([
            'name' => 'Sunrise Old Age Home',
            'type' => 'old-age-home',
            'city' => 'Springfield',
        ]);

        $org2 = Organization::create([
            'name' => 'Hope Orphanage',
            'type' => 'orphanage',
            'city' => 'Riverton',
        ]);

        FoodDonation::create([
            'donor_id' => $donor1->id,
            'food_type' => 'Cooked Meals',
            'quantity' => 20,
            'location' => '123 Main St',
            'expiry_time' => now()->addHours(6),
            'status' => FoodDonation::STATUS_PENDING,
        ]);

        FoodDonation::create([
            'donor_id' => $donor2->id,
            'food_type' => 'Bread and Pastries',
            'quantity' => 30,
            'location' => '456 Market Ave',
            'expiry_time' => now()->addHours(8),
            'status' => FoodDonation::STATUS_PENDING,
        ]);

        FoodDonation::create([
            'donor_id' => $donor1->id,
            'food_type' => 'Fruits',
            'quantity' => 15,
            'location' => '789 Park Blvd',
            'expiry_time' => now()->addHours(5),
            'status' => FoodDonation::STATUS_PENDING,
        ]);
    }
}
