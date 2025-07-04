<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class ProductVarietyDetail
 * 
 * @property int $id
 * @property int $product_id
 * @property int $variety_detail_id
 * @property int $price
 * @property int|null $discounted_price
 * @property int $stock
 * @property int $min
 * @property int $max
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Product $product
 * @property VarietyDetail $variety_detail
 *
 * @package App\Models
 */
class ProductVarietyDetail extends Model
{
	use SoftDeletes;
	protected $table = 'product_variety_details';

	protected $casts = [
		'product_id' => 'int',
		'variety_detail_id' => 'int',
		'price' => 'int',
		'discounted_price' => 'int',
		'stock' => 'int',
		'min' => 'int',
		'max' => 'int'
	];

	protected $fillable = [
		'product_id',
		'sepid_id',
		'variety_detail_id',
		'price',
		'discounted_price',
		'stock',
		'min',
		'sepid_id',
		'count',
		'max'
	];

	public function product()
	{
		return $this->belongsTo(Product::class);
	}

	public function carts()
	{
		return $this->hasMany(Cart::class);
	}

	public function variety_detail()
	{
		return $this->belongsTo(VarietyDetail::class);
	}


	public function DiscountPercent()
	{

		if ($this->final_price && $this->final_price != $this->price) {
			return round((($this->price - $this->discounted_price) / $this->price) * 100, 2);
		}
		return 0;
	}



	protected static function booted()
	{
		static::creating(function ($productVariety) {
			$exists = self::where('product_id', $productVariety->product_id)
				->where('variety_detail_id', $productVariety->variety_detail_id)
				->first();

			if ($exists) {
				
				if($exists->has_order()){
					return false;
				}

				$exists->price = $productVariety->price;
				$exists->discounted_price = $productVariety->discounted_price;
				$exists->stock = $productVariety->stock;
				$exists->min = $productVariety->min;
				$exists->max = $productVariety->max;
				$exists->save();
				return false;
			}


			$productVariety->final_price = $productVariety->discounted_price ?: $productVariety->price;
		});

		static::updating(function ($productVariety) {
			$productVariety->final_price = $productVariety->discounted_price ?: $productVariety->price;
		});
	}


	public function has_order()
	{
		$order_detail = OrderDetail::where('variety_detail_id',$this->variety_detail_id)->where('product_id', $this->product_id)
			->exists();

		if ($order_detail) {
			return true;
		}


		return false;
	}
}
