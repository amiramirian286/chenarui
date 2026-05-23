<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureGraphic extends Model
{
    protected $fillable = [
        'garphic_service_id',
        'title',
        'image_path',
        'des',
    ];
}
