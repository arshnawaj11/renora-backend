<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoSetting extends Model
{
    protected $fillable = [
        'popup_enabled',
        'popup_title',
        'popup_message',
        'coupon_code',
        'checkout_hint_enabled',
        'checkout_hint_text',
    ];

    protected $casts = [
        'popup_enabled' => 'boolean',
        'checkout_hint_enabled' => 'boolean',
    ];
}