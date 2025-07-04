<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Taggable
 * 
 * @property int $id
 * @property int $tag_id
 * @property string $taggable_type
 * @property int $taggable_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Tag $tag
 *
 * @package App\Models
 */
class Taggable extends Model
{
	protected $table = 'taggables';

	protected $casts = [
		'tag_id' => 'int',
		'taggable_id' => 'int'
	];

	protected $fillable = [
		'tag_id',
		'taggable_type',
		'taggable_id'
	];

	public function tag()
	{
		return $this->belongsTo(Tag::class);
	}
}
