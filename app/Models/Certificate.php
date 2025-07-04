<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Certificate
 * 
 * @property int $id
 * @property string $title
 * @property string $des
 * @property string|null $image
 * @property string|null $meta
 * @property string $lang
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 *
 * @package App\Models
 */
class Certificate extends Model
{
	use SoftDeletes;
	protected $table = 'certificates';

	protected $fillable = [
		'title',
		'des',
		'image',
		'meta',
		'lang'
	];
}
