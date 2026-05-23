<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WebProduct extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'image_path',
        'price',
        'short_des',
        'des',
        'category_id',
        'steps_des',
    ];

    public function category()
	{
		return $this->belongsTo(Category::class)->withoutGlobalScope(SoftDeletingScope::class);;
	}
    public function galleries()
	{
		return $this->hasMany(WebProductGallery::class);
	}
}
