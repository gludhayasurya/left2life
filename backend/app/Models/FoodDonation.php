<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodDonation extends Model
{
    protected $fillable = [
        'donor_id',
        'organization_id',
        'food_type',
        'quantity',
        'location',
        'expiry_time',
        'status',
    ];

    protected $casts = [
        'expiry_time' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_ASSIGNED = 'assigned';
    public const STATUS_PICKED_UP = 'picked_up';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_COMPLETED = 'completed';

    public function donor()
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function pickup()
    {
        return $this->hasOne(Pickup::class);
    }
}
