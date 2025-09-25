<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PickupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'food_donation_id' => $this->food_donation_id,
            'volunteer_name' => $this->volunteer_name,
            'volunteer_phone' => $this->volunteer_phone,
            'pickup_time' => optional($this->pickup_time)->toIso8601String(),
            'status' => $this->status,
            'created_at' => optional($this->created_at)->toIso8601String(),
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}

