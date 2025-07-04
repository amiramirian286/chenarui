<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Galleryable
 * 
 * @property int $id
 * @property int $gallery_id
 * @property string $galleryable_type
 * @property int $galleryable_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Gallery $gallery
 *
 * @package App\Models
 */
class Galleryable extends Model
{
	protected $table = 'galleryables';

	protected $casts = [
		'gallery_id' => 'int',
		'galleryable_id' => 'int'
	];

	protected $fillable = [
		'gallery_id',
		'galleryable_type',
		'galleryable_id'
	];

	public function gallery()
	{
		return $this->belongsTo(Gallery::class);
	}
}
