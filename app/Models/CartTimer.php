<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CartTimer
 * 
 * @property int $id
 * @property int $duration
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class CartTimer extends Model
{
	protected $table = 'cart_timers';

	protected $casts = [
		'duration' => 'int'
	];

	protected $fillable = [
		'duration'
	];
}
