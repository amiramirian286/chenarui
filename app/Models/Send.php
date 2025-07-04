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
 * Class Send
 * 
 * @property int $id
 * @property string|null $title
 * @property int $price
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Order[] $orders
 *
 * @package App\Models
 */
class Send extends Model
{
	use SoftDeletes;
	protected $table = 'sends';

	protected $casts = [
		'price' => 'int'
	];

	protected $fillable = [
		'title',
		'price'
	];

	public function orders()
	{
		return $this->hasMany(Order::class);
	}

	public function has_order()
	{
		$order = Order::where('send_id', $this->id)->exists();

		if ($order) {
			return true;
		}
		return false;
	}
}
