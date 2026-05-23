<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebProductGallery extends Model
{
    protected $fillable = [
        'web_product_id',
        'image_path'
    ];
}
