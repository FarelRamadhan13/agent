<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainBooking extends Model
{
    protected $fillable = [
        'user_id',
        'schedule_id',
        'total_passengers',
        'status',
        'total_price',
        'payment_method',
        'payment_status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedule()
    {
        return $this->belongsTo(TrainSchedule::class, 'schedule_id');
    }

    public function order()
    {
        return $this->morphOne(Order::class, 'orderable');
    }
    
}
