<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'name',
        'detail',
        'image',
        'price'
    ];

    protected $casts = [
        'price' => 'decimal:2'
    ];

    /**
     * Get the product that owns the brand
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
