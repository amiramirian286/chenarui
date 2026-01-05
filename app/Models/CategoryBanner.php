<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryBanner extends Model
{
    protected $fillable = [
		'image_path',
		'title',
		'alt',
		'link'
	];
}
