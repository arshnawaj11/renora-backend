<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SizeGuideGroup extends Model
{
    protected $fillable = [
        'name',
        'fit_tips',
        'highlight_text',
        'status',
    ];

    public function rows()
    {
        return $this->hasMany(SizeGuideRow::class);
    }
}