<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class User
 * 
 * @property int $id
 * @property string $fname
 * @property string|null $lname
 * @property string $phone
 * @property Carbon|null $phone_verified_at
 * @property string|null $phone_verify_code
 * @property string|null $email
 * @property Carbon|null $email_verified_at
 * @property string|null $profile_photo_path
 * @property string|null $password
 * @property float $wallet
 * @property string|null $iban
 * @property int $has_access
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Address[] $addresses
 * @property Collection|Cart[] $carts
 * @property Collection|Order[] $orders
 * @property Collection|Review[] $reviews
 * @property Collection|Transaction[] $transactions
 * @property Collection|Wishlist[] $wishlists
 * @property Collection|Withdrawal[] $withdrawals
 *
 * @package App\Models
 */
class User extends Authenticatable
{
	use SoftDeletes;
	protected $table = 'users';

	protected $casts = [
		'phone_verified_at' => 'datetime',
		'email_verified_at' => 'datetime',
		'wallet' => 'float',
		'has_access' => 'int'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'fname',
		'lname',
		'phone',
		'phone_verified_at',
		'phone_verify_code',
		'email',
		'email_verified_at',
		'profile_photo_path',
		'password',
		'wallet',
		'iban',
		'has_access',
		'remember_token'
	];

	public function addresses()
	{
		return $this->hasMany(Address::class)->orderBy('id', 'desc')->orderBy('id', 'desc');
	}

	public function carts()
	{
		return $this->hasMany(Cart::class);
	}

	public function orders()
	{
		return $this->hasMany(Order::class);
	}

	public function reviews()
	{
		return $this->hasMany(Review::class)->orderBy('id', 'desc');
	}

	public function transactions()
	{
		return $this->hasMany(Transaction::class)->orderBy('id', 'desc');
	}

	public function wishlists()
	{
		return $this->hasMany(Wishlist::class)->whereHas('product', function($q){
			$q->whereHas('product_variety_details');
		});
	}

	public function withdrawals()
	{
		return $this->hasMany(Withdrawal::class);
	}
}
