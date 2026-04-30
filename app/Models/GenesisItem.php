<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GenesisItem extends Model
{
    protected $fillable = [
        'title',
        'label',
        'description',

        'preview_image',
        'main_image',
        'sub_images',

        'feature_1',
        'feature_2',
        'feature_3',

        'button_1_text',
        'button_1_link',
        'button_2_text',
        'button_2_link',

        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sub_images' => 'array',
        'is_active' => 'boolean',
    ];
}