<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationMockupItem extends Model
{
    protected $fillable = ['title','image_path', 'application_service_id'];
}
