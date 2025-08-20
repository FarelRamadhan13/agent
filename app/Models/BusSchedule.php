<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'bus_id',
        'route_id',
        'departure_time',
        'price'
    ];

    public function bus() : BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function route() : BelongsTo
    {
        return $this->belongsTo(BusRoute::class, 'route_id');
    }

    public function bookings() : HasMany
    {
        return $this->hasMany(BusBooking::class, 'schedule_id');
    }

    public function seatAvailable()
    {
        return $this->bus->seat_capacity - $this->bookings->where('status', 'booked')->map(function ($booking) {
            return $booking->total_person;
        })->sum();
    }
}
