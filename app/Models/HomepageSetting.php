<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_video',
        'hero_button_text',
        'hero_button_link',

        'drop_label',
        'drop_title',
        'drop_subtitle',
        'drop_video',

        'genesis_title',
        'genesis_subtitle',

        'manifesto_title',
        'manifesto_description',
        'manifesto_image',

        'reviews_title',
        'reviews_subtitle',

        'bestsellers_title',
        'bestsellers_subtitle',

        'bestsellers_background_type',
        'bestsellers_background_image',
        'bestsellers_background_video',
    ];
}