<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barber extends Model
{
    protected $fillable = [
        'barber_name',
        'skill_level',
    ];

    /**
     * Get the bookings for the barber.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
