<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Review
 * 
 * @property int $id
 * @property int $product_id
 * @property int $user_id
 * @property string|null $user_key
 * @property string|null $name
 * @property string|null $cm
 * @property int|null $rate
 * @property int|null $is_show
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Product $product
 * @property User $user
 *
 * @package App\Models
 */
class Review extends Model
{
	protected $table = 'reviews';

	protected $casts = [
		'product_id' => 'int',
		'user_id' => 'int',
		'rate' => 'int',
		'is_show' => 'int'
	];

	protected $fillable = [
		'product_id',
		'user_id',
		'user_key',
		'name',
		'cm',
		'rate',
		'is_show'
	];

	public function product()
	{
		return $this->belongsTo(Product::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
