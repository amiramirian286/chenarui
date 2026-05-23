<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariety extends Model
{
    protected $fillable = [
        'product_id',
        'variety_id',
        'sort',
    ];

    public function variety()
    {
        return $this->belongsTo(Variety::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
