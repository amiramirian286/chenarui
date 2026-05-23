<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Filament\Models\Contracts\HasAvatar;
/**
 * Class Admin
 * 
 * @property int $id
 * @property string $name
 * @property string|null $user_name
 * @property string|null $phone
 * @property Carbon|null $phone_verified_at
 * @property string|null $phone_verify_code
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $profile_photo_path
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 *
 * @package App\Models
 */
class Admin extends Authenticatable implements FilamentUser, HasAvatar
{
	use SoftDeletes;
	protected $table = 'admins';

	protected $casts = [
		'phone_verified_at' => 'datetime',
		'email_verified_at' => 'datetime'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'name',
		'user_name',
		'phone',
		'phone_verified_at',
		'phone_verify_code',
		'email',
		'email_verified_at',
		'password',
		'profile_photo_path',
		'remember_token'
	];

	public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
    
    
    public function getFilamentAvatarUrl(): ?string
    {
        return asset('assets/images/profile-9.png');
    }
}
