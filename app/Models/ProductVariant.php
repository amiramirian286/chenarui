<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'price',
        'stock',
        'max_order',
        'combination_hash',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function product_variant_details()
    {
        return $this->hasMany(ProductVariantDetail::class);
    }

    
    
    public function product_variety_details()
    {
        return $this->belongsToMany(
            ProductVarietyDetail::class,
            'product_variant_details',
            'product_variant_id',
            'product_variety_detail_id'
        );
    }
}
