<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'orderable_id',
        'orderable_type',
        'title',
        'external_id',
        'url',
        'amount',
        'status',
        'voucher_code',
        'discount_amount',
    ];

    public function orderable()
    {
        return $this->morphTo();
    }
}
