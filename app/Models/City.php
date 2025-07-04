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
 * Class City
 * 
 * @property int $id
 * @property int $province_id
 * @property string|null $title
 * @property float|null $latitude
 * @property float|null $longitude
 * @property int $is_approved
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Province $province
 * @property Collection|Address[] $addresses
 * @property Collection|Neighbourhood[] $neighbourhoods
 *
 * @package App\Models
 */
class City extends Model
{
	use SoftDeletes;
	protected $table = 'cities';

	protected $casts = [
		'province_id' => 'int',
		'latitude' => 'float',
		'longitude' => 'float',
		'is_approved' => 'int'
	];

	protected $fillable = [
		'province_id',
		'title',
		'latitude',
		'longitude',
		'is_approved'
	];

	public function province()
	{
		return $this->belongsTo(Province::class);
	}

	public function addresses()
	{
		return $this->hasMany(Address::class);
	}

	public function neighbourhoods()
	{
		return $this->hasMany(Neighbourhood::class);
	}
}
