<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductsVariants extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'color_name',
        'color_code',
    ];

    protected $table = 'products_variants';

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }
}
