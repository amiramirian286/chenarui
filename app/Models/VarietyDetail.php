<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class VarietyDetail
 * 
 * @property int $id
 * @property int $variety_id
 * @property string|null $title
 * @property string|null $color_code
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Variety $variety
 * @property Collection|Cart[] $carts
 * @property Collection|OrderDetail[] $order_details
 * @property Collection|Product[] $products
 *
 * @package App\Models
 */
class VarietyDetail extends Model
{
	use SoftDeletes;
	protected $table = 'variety_details';

	protected $casts = [
		'variety_id' => 'int'
	];

	protected $fillable = [
		'variety_id',
		'title',
		'color_code',
		'price'
	];

	public function variety()
	{
		return $this->belongsTo(Variety::class);
	}

	public function carts()
	{
		return $this->hasMany(Cart::class);
	}

	public function order_details()
	{
		return $this->hasMany(OrderDetail::class);
	}

	public function products()
	{
		return $this->belongsToMany(Product::class, 'product_variety_details')
			->withPivot('id', 'price', 'discounted_price', 'stock', 'min', 'max', 'deleted_at')
			->withTimestamps();
	}


	public function has_order()
	{
		$order_detail = OrderDetail::where('variety_detail_id', $this->id)
			->exists();

		if ($order_detail) {
			return true;
		}
		return false;
	}
}
