<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerLogo extends Model
{
    protected $fillable = ['image_path', 'web_linke', 'image_alt'];
}
