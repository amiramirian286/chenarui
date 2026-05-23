<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WesiteTemplate extends Model
{
    protected $fillable = [
        'title',
        'image_path',
        'template_category_id',
        'like',
        'demo_link',
        'dl_link',
        'type'
    ];
    public function template_category()
	{
		return $this->belongsTo(TemplateCategory::class);
	}
    

}
