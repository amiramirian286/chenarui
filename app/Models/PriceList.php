<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceList extends Model
{
    protected $fillable = [
        'title',
        'tag_label',
        'tag_label_color',
        'sub_title',
        'base_price',
        'type',
    ];

    public function price_list_items()
	{
		return $this->hasMany(PriceListItem::class);
	}
}
