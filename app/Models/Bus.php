<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Bus extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'seat_capacity'];

    public function schedules() : HasMany
    {
        return $this->hasMany(BusSchedule::class);
    }

    public function bookings() : HasManyThrough
    {
        return $this->hasManyThrough(BusBooking::class, BusSchedule::class, 'bus_id', 'schedule_id', 'id', 'id');
    }

    
}
