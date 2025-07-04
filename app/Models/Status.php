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
 * Class Status
 * 
 * @property int $id
 * @property string|null $title
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Order[] $orders
 *
 * @package App\Models
 */
class Status extends Model
{
	use SoftDeletes;
	protected $table = 'statuses';

	protected $fillable = [
		'title'
	];

	public function orders()
	{
		return $this->hasMany(Order::class);
	}
}
