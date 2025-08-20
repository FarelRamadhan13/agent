<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataPackage extends Model
{
    /** @use HasFactory<\Database\Factories\DataPackageFactory> */
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'name',
        'quota',
        'validity_period',
        'description',
        'price'
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }
}
