<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainSchedule extends Model
{
    /** @use HasFactory<\Database\Factories\TrainScheduleFactory> */
    use HasFactory;

    protected $fillable = [
        'train_id',
        'departure_station_id',
        'arrival_station_id',
        'departure_time',
        'arrival_time',
        'price'
    ];

    public function train(): BelongsTo
    {
        return $this->belongsTo(Train::class, 'train_id');
    }

    public function departureStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'departure_station_id');
    }

    public function arrivalStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'arrival_station_id');
    }

    public function bookings()
    {
        return $this->hasMany(TrainBooking::class, 'schedule_id');
    }

    public function seatAvailable()
    {
        return $this->train->max_passengers - $this->bookings->where('status', 'booked')->map(function ($booking) {
            return $booking->total_passengers;
        })->sum();
    }
}
