<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureSeoItem extends Model
{
    protected $fillable = [
        'seo_service_id',
        'title',
        'image_path',
        'des',
    ];
}
