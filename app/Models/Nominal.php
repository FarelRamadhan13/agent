<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nominal extends Model
{
    /** @use HasFactory<\Database\Factories\NominalFactory> */
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'amount',
        'price',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }
}
