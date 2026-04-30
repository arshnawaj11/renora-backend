<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SizeGuideRow extends Model
{
    protected $fillable = [
        'size_guide_group_id',
        'size',
        'chest',
        'length',
    ];

    public function group()
    {
        return $this->belongsTo(SizeGuideGroup::class, 'size_guide_group_id');
    }
}