<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariantDetail extends Model
{
    protected $fillable = [
        'product_variant_id',
        'product_variety_detail_id',
    ];

    public function product_variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function product_variety_detail()
    {
        return $this->belongsTo(ProductVarietyDetail::class);
    }
}
