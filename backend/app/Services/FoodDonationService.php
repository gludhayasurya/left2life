<?php

namespace App\Services;

use App\Models\{FoodDonation, Organization, Pickup, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class FoodDonationService
{
    public function createDonation(User $donor, array $data): FoodDonation
    {
        return FoodDonation::create([
            'donor_id' => $donor->id,
            'food_type' => $data['food_type'],
            'quantity' => $data['quantity'],
            'location' => $data['location'],
            'expiry_time' => $data['expiry_time'],
            'status' => FoodDonation::STATUS_PENDING,
        ]);
    }

    public function updateDonation(FoodDonation $donation, array $data): FoodDonation
    {
        $donation->fill($data);
        $donation->save();
        return $donation;
    }

    public function deleteDonation(FoodDonation $donation): void
    {
        $donation->delete();
    }

    public function assignToOrganization(FoodDonation $donation, int $organizationId): FoodDonation
    {
        $organization = Organization::findOrFail($organizationId);
        $donation->organization()->associate($organization);
        $donation->status = FoodDonation::STATUS_ASSIGNED;
        $donation->save();
        return $donation;
    }

    public function schedulePickup(FoodDonation $donation, array $data): FoodDonation
    {
        DB::transaction(function () use ($donation, $data) {
            $pickup = $donation->pickup()->updateOrCreate([], [
                'volunteer_name' => $data['volunteer_name'],
                'volunteer_phone' => $data['volunteer_phone'],
                'pickup_time' => $data['pickup_time'],
                'status' => Pickup::STATUS_SCHEDULED,
            ]);

            $donation->status = FoodDonation::STATUS_PICKED_UP; // will be updated by status later
            $donation->save();
        });

        return $donation->fresh();
    }

    public function updateStatus(FoodDonation $donation, string $status): FoodDonation
    {
        $donation->status = $status;
        $donation->save();
        return $donation;
    }
}

