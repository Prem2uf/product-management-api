<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'description', 
        'seller_id'
    ];

    /**
     * Get the seller that owns the product
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Get the brands for the product
     */
    public function brands()
    {
        return $this->hasMany(Brand::class);
    }

    /**
     * Get categories for the product
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_category');
    }

    /**
     * Calculate total price from all brands
     */
    public function getTotalPriceAttribute()
    {
        return $this->brands->sum('price');
    }
}
