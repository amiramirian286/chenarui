<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Withdrawal
 * 
 * @property int $id
 * @property int $user_id
 * @property int $price
 * @property int $status
 * @property int|null $wallet
 * @property string|null $response
 * @property string|null $file_path
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class Withdrawal extends Model
{
	use SoftDeletes;
	protected $table = 'withdrawals';

	protected $casts = [
		'user_id' => 'int',
		'price' => 'int',
		'status' => 'int',
		'wallet' => 'int'
	];

	protected $fillable = [
		'user_id',
		'price',
		'status',
		'wallet',
		'response',
		'file_path'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
