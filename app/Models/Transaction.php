<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Transaction
 * 
 * @property int $id
 * @property int $user_id
 * @property int|null $order_id
 * @property int|null $price
 * @property string|null $referenceId
 * @property int|null $type
 * @property int|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Order|null $order
 * @property User $user
 *
 * @package App\Models
 */
class Transaction extends Model
{
	use SoftDeletes;
	protected $table = 'transactions';

	protected $casts = [
		'user_id' => 'int',
		'order_id' => 'int',
		'price' => 'int',
		'type' => 'int',
		'status' => 'int'
	];

	protected $fillable = [
		'user_id',
		'order_id',
		'price',
		'referenceId',
		'type',
		'status',
		'authority'
	];

	public function order()
	{
		return $this->belongsTo(Order::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}


}
