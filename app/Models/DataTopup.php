<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataTopup extends Model
{
    /** @use HasFactory<\Database\Factories\DataTopupFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'provider_id',
        'data_package_id',
        'phone_number',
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

    public function dataPackage(): BelongsTo
    {
        return $this->belongsTo(DataPackage::class);
    }

    public function order()
    {
        return $this->morphOne(Order::class, 'orderable');
    }
}
