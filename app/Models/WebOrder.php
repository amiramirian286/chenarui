<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WebOrder extends Model
{
    protected $fillable = [
        'user_id',
        'web_product_id',
        'price',
        'status',
        'des',
        'payment_status',
        'authority',
        'reference_id',
        'paid_at',
        'web_link'
    ];

    public function user()
	{
		return $this->belongsTo(User::class);
	}
    public function web_product()
	{
		return $this->belongsTo(WebProduct::class)->withoutGlobalScope(SoftDeletingScope::class);;
	}
}
