<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * Class OrderDetail
 * 
 * @property int $id
 * @property int $order_id
 * @property int $product_id
 * @property int $variety_detail_id
 * @property int|null $price
 * @property int|null $discounted_price
 * @property int $quantity
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Order $order
 * @property Product $product
 * @property VarietyDetail $variety_detail
 *
 * @package App\Models
 */
class OrderDetail extends Model
{
	protected $table = 'order_details';

	protected $casts = [
		'order_id' => 'int',
		'product_id' => 'int',
		'variety_detail_id' => 'int',
		'price' => 'int',
		'discounted_price' => 'int',
		'quantity' => 'int'
	];

	protected $fillable = [
		'order_id',
		'product_id',
		'variety_detail_id',
		'price',
		'discounted_price',
		'quantity',
		'variant_summary',
		'product_variant_id'
	];

	public function order()
	{
		return $this->belongsTo(Order::class);
	}

	public function product()
	{
		return $this->belongsTo(Product::class);
	}

	 public function getTotalPriceAttribute()
    {
        return $this->price * $this->quantity;
    }

    public function product_variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class)->withoutGlobalScope(SoftDeletingScope::class);
    }
}
