<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'schedule_id',
        'total_person',
        'total_price',
        'payment_method',
        'payment_status',
        'status'
    ];

    public function user() : BelongsTo 
    {
        return $this->belongsTo(User::class);
    }

    public function schedule() : BelongsTo
    {
        return $this->belongsTo(BusSchedule::class);
    }

    public function order()
    {
        return $this->morphOne(Order::class, 'orderable');
    }
}
