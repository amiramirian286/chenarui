<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureMarketing extends Model
{
    protected $fillable = [
        'marketing_service_id',
        'title',
        'image_path',
        'des',
    ];
}
