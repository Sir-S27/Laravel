<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VariantStok extends Model
{
    use HasFactory;
    protected $fillable = [
        'variant_id',
        'size_id',
        'stok',
        'price',
    ];

    protected $table = 'variant_stok';
    public function size()
    {
        return $this->belongsTo(ProductsSize::class, 'size_id', 'id');
    }
}
