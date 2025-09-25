<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'type',
        'contact_person',
        'phone',
        'address',
        'city',
    ];

    public function donations()
    {
        return $this->hasMany(FoodDonation::class);
    }
}
