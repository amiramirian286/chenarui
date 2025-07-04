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
 * Class Neighbourhood
 * 
 * @property int $id
 * @property int $city_id
 * @property string $title
 * @property float|null $latitude
 * @property float|null $longitude
 * @property int $is_approved
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property City $city
 * @property Collection|Address[] $addresses
 *
 * @package App\Models
 */
class Neighbourhood extends Model
{
	use SoftDeletes;
	protected $table = 'neighbourhoods';

	protected $casts = [
		'city_id' => 'int',
		'latitude' => 'float',
		'longitude' => 'float',
		'is_approved' => 'int'
	];

	protected $fillable = [
		'city_id',
		'title',
		'latitude',
		'longitude',
		'is_approved'
	];

	public function city()
	{
		return $this->belongsTo(City::class);
	}

	public function addresses()
	{
		return $this->hasMany(Address::class);
	}
}
