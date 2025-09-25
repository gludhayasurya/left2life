<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pickup extends Model
{
    protected $fillable = [
        'food_donation_id',
        'volunteer_name',
        'volunteer_phone',
        'pickup_time',
        'status',
    ];

    protected $casts = [
        'pickup_time' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_PICKED_UP = 'picked_up';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_COMPLETED = 'completed';

    public function donation()
    {
        return $this->belongsTo(FoodDonation::class, 'food_donation_id');
    }
}
