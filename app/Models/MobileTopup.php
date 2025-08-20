<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobileTopup extends Model
{
    protected $fillable = [
        'user_id',
        'phone_number',
        'provider_id',
        'nominal_id',
        'status'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }

    public function nominal(): BelongsTo
    {
        return $this->belongsTo(Nominal::class);
    }

    public function order()
    {
        return $this->morphOne(Order::class, 'orderable');
    }
}
