<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'expires_at',
        'usage_limit',
        'used_count',
        'status',
    ];

    protected $casts = [
        'expires_at' => 'date',
        'status' => 'boolean',
    ];
}