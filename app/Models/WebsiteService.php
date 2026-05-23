<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteService extends Model
{
    protected $fillable = [
        'main_banner',
        'second_banner',
        'third_banner',
        'fourth_banner',
        'meta'
    ];

    public function counters()
	{
		return $this->hasMany(CounterSiteItem::class);
	}
    public function features()
	{
		return $this->hasMany(FeatureSiteItem::class);
	}

}
