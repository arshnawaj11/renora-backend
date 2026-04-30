<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DropSubscriber;

class Drop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'launch_date',
        'status',
    ];

    // RELATION: Drop → Products
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // RELATION: Drop → Subscribers
    public function subscribers()
    {
        return $this->hasMany(DropSubscriber::class);
    }
}