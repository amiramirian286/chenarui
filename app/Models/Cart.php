<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Cart
 * 
 * @property int $id
 * @property int|null $user_id
 * @property string|null $user_key
 * @property int|null $product_id
 * @property int|null $variety_detail_id
 * @property int $quantity
 * @property int $price
 * @property int|null $discounted_price
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Product|null $product
 * @property User|null $user
 * @property VarietyDetail|null $variety_detail
 *
 * @package App\Models
 */
class Cart extends Model
{
	use SoftDeletes; 
	protected $table = 'carts';

	protected $casts = [
		'user_id' => 'int',
		'product_id' => 'int',
		'product_variant_id' => 'int',
		'quantity' => 'int',
		'price' => 'int',
		'original_price' => 'int'
	];

	protected $fillable = [
		'user_id',
		'user_key',
		'product_id',
		'product_variant_id',
		'quantity',
		'price',
		'original_price'
	];

	public function product()
	{
		return $this->belongsTo(Product::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function variety_detail()
	{
		return $this->belongsTo(VarietyDetail::class);
	}

	public function productVariety()
	{
		return $this->belongsTo(ProductVarietyDetail::class, 'product_variety_detail_id');
	}
	
	public static function TotalPrice()
	{
		if (Auth::check()) {
			$carts = Cart::where('user_id', Auth::id())->get();
			$final = 0; 
			foreach($carts as $cart){
				
					$final += $cart->price*$cart->quantity;
				
			}
			return $final;
		} else {
			return 0;
		}
	}

	public static function PaymentPrice()
	{
		if (Auth::check()) {
			$carts = Cart::where('user_id', Auth::id())->get();
			$final = 0; 
			foreach($carts as $cart){
				$final += $cart->price*$cart->quantity;
			}
			return $final;
		} else {
			return 0;
		}
	}

	public static function has_discount()
	{
		if (Auth::check()) {
			return Cart::where('user_id', Auth::id())->whereNotNull('discounted_price')::exists();
		} else {
			return 0;
		}
	}

	public function priceUp()
	{
		if($this->productVariety->discounted_price){
			if($this->discounted_price){
				if($this->productVariety->discounted_price > $this->discounted_price){
					return number_format($this->productVariety->discounted_price - $this->discounted_price );
				}
			}else{
				if($this->productVariety->discounted_price > $this->price){
					return number_format($this->productVariety->discounted_price - $this->price );
				}
			}
		}else{
			if($this->discounted_price){
				if($this->productVariety->price > $this->discounted_price){
					return number_format($this->productVariety->price - $this->discounted_price );
				}else{
					return number_format($this->productVariety->price - $this->price );
				}
			}
		}

		return false;

	}
	public function priceDown()
	{
		if($this->productVariety->discounted_price){
			
			if($this->discounted_price){
				if($this->productVariety->discounted_price < $this->discounted_price){
					return number_format($this->discounted_price - $this->productVariety->discounted_price);
				}
			}else{
		
				if($this->productVariety->discounted_price < $this->price){
					return number_format($this->price - $this->productVariety->discounted_price);
				}
			}
		}else{
			
			if($this->productVariety->price < $this->price){
				if($this->discounted_price){
					return number_format($this->discounted_price - $this->productVariety->price );
				}else{
					return number_format($this->price - $this->productVariety->price );
				}
			}
		}
		
		return false;
	}
	public function priceUpdated()
	{
		if(!is_null($this->product_variant_id)){
			$this->price =  $this->product_variant->price * (100-$this->product->discount_percent)/100;
			$this->original_price =  $this->product_variant->price;
		}else{
			$this->price =  $this->product->base_price * (100-$this->product->discount_percent)/100;
			$this->original_price =  $this->product->base_price;
		}
		$this->save();
	}



	

    public function product_variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class)->withoutGlobalScope(SoftDeletingScope::class);
    }
}
