<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    /** @use HasFactory<\Database\Factories\ProviderFactory> */
    use HasFactory;

    protected $fillable = ['name', 'prefixes'];

    public function nominals(): HasMany
    {
        return $this->hasMany(Nominal::class, 'provider_id');
    }

    public function dataPackages(): HasMany
    {
        return $this->hasMany(DataPackage::class, 'provider_id');
    }
}
