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
 * Class Province
 * 
 * @property int $id
 * @property string|null $title
 * @property float|null $latitude
 * @property float|null $longitude
 * @property int $is_approved
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Address[] $addresses
 * @property Collection|City[] $cities
 *
 * @package App\Models
 */
class Province extends Model
{
	use SoftDeletes;
	protected $table = 'provinces';

	protected $casts = [
		'latitude' => 'float',
		'longitude' => 'float',
		'is_approved' => 'int'
	];

	protected $fillable = [
		'title',
		'latitude',
		'longitude',
		'is_approved'
	];

	public function addresses()
	{
		return $this->hasMany(Address::class);
	}

	public function cities()
	{
		return $this->hasMany(City::class);
	}
}
