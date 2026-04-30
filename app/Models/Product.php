<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'drop_id',
        'size_guide_group_id', // ✅ NEW
        'name',
        'slug',
        'description',
        'price',
        'sale_price',
        'main_image',
        'is_featured',
        'status',
    ];

    // =============================
    // RELATIONSHIPS
    // =============================

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function drop()
    {
        return $this->belongsTo(Drop::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }

    public function colors()
    {
        return $this->hasMany(ProductColor::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function bestsellerItems()
    {
        return $this->hasMany(\App\Models\BestsellerItem::class);
    }

    // =============================
    // 🔥 SIZE GUIDE RELATION
    // =============================

    public function sizeGuide()
    {
        return $this->belongsTo(\App\Models\SizeGuideGroup::class, 'size_guide_group_id');
    }
}