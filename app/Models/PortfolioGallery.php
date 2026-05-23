<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioGallery extends Model
{
    protected $fillable = ['image_path'];

    public function portfolio()
	{
		return $this->belongsTo(Portfolio::class);
	}

}
