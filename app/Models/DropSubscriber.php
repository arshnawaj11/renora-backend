<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DropSubscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'drop_id',
        'name',
        'email',
        'phone',
    ];

    public function drop()
    {
        return $this->belongsTo(Drop::class);
    }
}