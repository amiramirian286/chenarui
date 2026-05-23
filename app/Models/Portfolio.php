<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class Portfolio extends Model
{
    protected $fillable = [
        'title',
        'link',
        'application_link',
        'image_path',
        'descriptions',
        'goal',
        'technical_info',
        'customer_name',
        'customer_service',
        'short_descriptions',
        'portfolio_category_id'
    ];
    
	public function portfolio_category()
	{
		return $this->belongsTo(PortfolioCategory::class)->withoutGlobalScope(SoftDeletingScope::class);
	}
	public function portfolio_galleries()
	{
		return $this->hasMany(PortfolioGallery::class);
	}
}
