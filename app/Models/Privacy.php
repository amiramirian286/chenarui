<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Privacy
 * 
 * @property int $id
 * @property string $title
 * @property string $des
 * @property string $lang
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 *
 * @package App\Models
 */
class Privacy extends Model
{
	use SoftDeletes;
	protected $table = 'privacies';

	protected $fillable = [
		'title',
		'des',
		'lang'
	];
}
