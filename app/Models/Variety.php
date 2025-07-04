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
 * Class Variety
 * 
 * @property int $id
 * @property string|null $title
 * @property int|null $have_color
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Product[] $products
 * @property Collection|VarietyDetail[] $variety_details
 *
 * @package App\Models
 */
class Variety extends Model
{
	use SoftDeletes;
	protected $table = 'varieties';

	protected $casts = [
		'have_color' => 'int'
	];

	protected $fillable = [
		'title',
		'have_color'
	];

	public function products()
	{
		return $this->hasMany(Product::class);
	}

	public function variety_details()
	{
		return $this->hasMany(VarietyDetail::class);
	}


	public function has_order()
	{
		foreach($this->variety_details as $detail){
			$order_detail = OrderDetail::whereHas('variety_detail', function($query) use ($detail){
				$query->where('variety_detail_id', $detail->id);
			})
			->exists();

			if($order_detail){
				return true;
			}
		}

		return false;
	}
}
