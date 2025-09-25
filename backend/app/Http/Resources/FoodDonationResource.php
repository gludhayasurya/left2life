<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FoodDonationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'donor' => [
                'id' => $this->donor?->id,
                'name' => $this->donor?->name,
            ],
            'organization' => $this->whenLoaded('organization', function () {
                return [
                    'id' => $this->organization?->id,
                    'name' => $this->organization?->name,
                ];
            }),
            'food_type' => $this->food_type,
            'quantity' => $this->quantity,
            'location' => $this->location,
            'expiry_time' => optional($this->expiry_time)->toIso8601String(),
            'status' => $this->status,
            'pickup' => $this->whenLoaded('pickup', function () {
                return [
                    'volunteer_name' => $this->pickup?->volunteer_name,
                    'volunteer_phone' => $this->pickup?->volunteer_phone,
                    'pickup_time' => optional($this->pickup?->pickup_time)->toIso8601String(),
                    'status' => $this->pickup?->status,
                ];
            }),
            'created_at' => optional($this->created_at)->toIso8601String(),
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}

