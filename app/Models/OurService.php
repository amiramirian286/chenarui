<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OurService extends Model
{
    protected $fillable = [
        'title',
        'image_path',
        'custom_link',
        'short_des',
        'des',
    ];
}
