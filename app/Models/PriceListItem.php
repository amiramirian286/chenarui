<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceListItem extends Model
{
    protected $fillable = ['price_list_id','label','value'];
    public function price_list()
	{
		return $this->belongsTo(PriceList::class);
	}
}
