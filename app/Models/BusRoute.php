<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusRoute extends Model
{
    use HasFactory;

    protected $fillable = ['from_city', 'to_city'];

    public function schedules() : HasMany
    {
        return $this->hasMany(BusSchedule::class, 'route_id');
    }
}
