<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Train extends Model
{
    /** @use HasFactory<\Database\Factories\TrainFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'class',
        'max_passengers'
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(TrainSchedule::class, 'train_id');
    }
}
