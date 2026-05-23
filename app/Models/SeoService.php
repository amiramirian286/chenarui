<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoService extends Model
{
    protected $fillable = [
        'main_banner',
        'second_banner',
        'third_banner',
        'meta',
    ];

    public function features()
	{
		return $this->hasMany(FeatureSeoItem::class);
	}
}
