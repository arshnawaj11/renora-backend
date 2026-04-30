<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipping_fee',
        'free_shipping_minimum',
        'cart_trust_text',
        'free_delivery_message',
        'product_badge_1',
        'product_badge_2',
        'product_badge_3',
        'size_guide_text',
        'shipping_info_text',
        'return_info_text',
    ];
}