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
 * Class Address
 * 
 * @property int $id
 * @property int $user_id
 * @property string $fname
 * @property string $lname
 * @property string $phone
 * @property int $province_id
 * @property int $city_id
 * @property int $neighbourhood_id
 * @property string $address
 * @property string|null $postcode
 * @property string|null $number
 * @property string|null $unit
 * @property string|null $name
 * @property float|null $lat
 * @property float|null $lng
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property City $city
 * @property Neighbourhood $neighbourhood
 * @property Province $province
 * @property User $user
 * @property Collection|Order[] $orders
 *
 * @package App\Models
 */
class Address extends Model
{
	use SoftDeletes;
	protected $table = 'addresses';

	protected $casts = [
		'user_id' => 'int',
		'province_id' => 'int',
		'city_id' => 'int',
		'neighbourhood_id' => 'int',
		'lat' => 'float',
		'lng' => 'float'
	];

	protected $fillable = [
		'user_id',
		'fname',
		'lname',
		'phone',
		'province_id',
		'city_id',
		'neighbourhood_id',
		'address',
		'postcode',
		'number',
		'unit',
		'name',
		'lat',
		'lng',
		'description'
	];

	public function city()
	{
		return $this->belongsTo(City::class);
	}

	public function neighbourhood()
	{
		return $this->belongsTo(Neighbourhood::class);
	}

	public function province()
	{
		return $this->belongsTo(Province::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function orders()
	{
		return $this->hasMany(Order::class);
	}
}
