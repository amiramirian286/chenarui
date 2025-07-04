<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ContactU
 * 
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $title
 * @property string $message
 * @property string $status
 * @property string $lang
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class ContactU extends Model
{
	protected $table = 'contact_us';

	protected $fillable = [
		'name',
		'phone',
		'email',
		'title',
		'message',
		'status',
		'lang'
	];
}
