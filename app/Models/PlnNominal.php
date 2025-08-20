<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlnNominal extends Model
{
    /** @use HasFactory<\Database\Factories\PlnNominalFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'nominal',
        'price'
    ];

    public function electricityTopup(): HasMany
    {
        return $this->hasMany(ElectricityTopup::class, 'pln_nominal_id');
    }
    
}
