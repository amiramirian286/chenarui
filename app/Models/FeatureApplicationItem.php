<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureApplicationItem extends Model
{
    protected $fillable = [
        'application_service_id',
        'title',
        'image_path',
        'des',
    ];
}
