<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'variant_id',
        'image_url',
        'is_primary',
    ];

    protected $table = 'product_image';
    public function variant()
    {
        return $this->belongsTo(ProductsVariants::class, 'variant_id', 'id');
    }
}

