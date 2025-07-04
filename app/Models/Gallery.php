<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Gallery
 * 
 * @property int $id
 * @property string $image_path
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Galleryable[] $galleryables
 *
 * @package App\Models
 */
class Gallery extends Model
{
	protected $table = 'galleries';

	protected $fillable = [
		'image_path'
	];

	public function galleryables()
	{
		return $this->hasMany(Galleryable::class);
	}
}
