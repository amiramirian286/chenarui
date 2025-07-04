<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Order
 * 
 * @property int $id
 * @property int $user_id
 * @property int|null $price
 * @property int $send_id
 * @property int|null $send_price
 * @property int|null $status_id
 * @property int $address_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Address $address
 * @property Send $send
 * @property Status|null $status
 * @property User $user
 * @property Collection|OrderDetail[] $order_details
 * @property Collection|Transaction[] $transactions
 *
 * @package App\Models
 */
class Order extends Model
{
	protected $table = 'orders';

	protected $casts = [
		'user_id' => 'int',
		'price' => 'int',
		'send_id' => 'int',
		'send_price' => 'int',
		'status_id' => 'int',
		'address_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'price',
		'send_id',
		'send_price',
		'status_id',
		'address_id'
	];

	public function address()
	{
		return $this->belongsTo(Address::class)->withTrashed();
	}

	public function send()
	{
		return $this->belongsTo(Send::class)->withTrashed();
	}

	public function status()
	{
		return $this->belongsTo(Status::class)->withTrashed();
	}

	public function user()
	{
		return $this->belongsTo(User::class)->withTrashed();
	}

	public function order_details()
	{
		return $this->hasMany(OrderDetail::class);
	}

	public function transactions()
	{
		return $this->hasMany(Transaction::class, 'order_id')->withTrashed();
	}


	
	public function orginal_prices()
	{
		return $this->order_details->sum('price');
	}


	public function total_price()
	{
		return $this->order_details->sum('discounted_price');
	}
	

	public function has_discount()
	{
		$count = $this->order_details->where('discounted_price', '!=', 'price' )->count();
		if($count > 0){
			return true ;
		}else{
			return false;
		}
	}



}
