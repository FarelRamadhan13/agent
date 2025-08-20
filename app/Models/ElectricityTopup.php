<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ElectricityTopup extends Model
{
    protected $fillable = [
        'user_id',
        'pln_nominal_id',
        'meter_number',
        'status',
        'token_code'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plnNominal(): BelongsTo
    {
        return $this->belongsTo(PlnNominal::class, 'pln_nominal_id');
    }

    public function order()
    {
        return $this->morphOne(Order::class, 'orderable');
    }
}
