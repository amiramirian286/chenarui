<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationService extends Model
{
    protected $fillable = [
        'main_banner',
        'second_banner',
        'third_banner',
        'meta',
        'mockup'
    ];

    public function features()
	{
		return $this->hasMany(FeatureApplicationItem::class);
	}
    public function mockups()
	{
		return $this->hasMany(ApplicationMockupItem::class);
	}
}
