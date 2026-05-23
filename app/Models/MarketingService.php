<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingService extends Model
{
    protected $fillable = [
        'main_banner',
        'second_banner',
        'third_banner',
        'fourth_banner',
        'meta',
    ];
    public function features()
    {
        return $this->hasMany(FeatureMarketing::class);
    }
}
