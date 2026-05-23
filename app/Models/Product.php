<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;

/**
 * Class Product
 * 
 * @property int $id
 * @property string|null $fa_name
 * @property string|null $en_name
 * @property int $variety_id
 * @property string|null $audio_path
 * @property string|null $video_path
 * @property string|null $image_path
 * @property string|null $document_path
 * @property string|null $short_des
 * @property string|null $long_des
 * @property string|null $review
 * @property string|null $meta
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Variety $variety
 * @property Collection|Cart[] $carts
 * @property Collection|OrderDetail[] $order_details
 * @property Collection|ProductCategory[] $product_categories
 * @property Collection|ProductFeature[] $product_features
 * @property Collection|VarietyDetail[] $variety_details
 * @property Collection|Review[] $reviews
 * @property Collection|Wishlist[] $wishlists
 *
 * @package App\Models
 */
class Product extends Model
{
	protected $table = 'products';

	protected $casts = [
		'variety_id' => 'int'
	];

	protected $fillable = [
		'fa_name',
		'en_name',
		'variety_id',
		'audio_path',
		'video_path',
		'image_path',
		'document_path',
		'short_des',
		'long_des',
		'review',
		'code',
		'meta',
		'base_price',
		'base_stock',
		'base_max_order',
		'discount_percent',
	];

	 public function is_available(): bool
    {
        // If product has variants
        if ($this->product_variants()->exists()) {
            return $this->product_variants()
                ->where('stock', '>', 0)
                ->exists();
        }

        // Otherwise, check base stock
        return $this->base_stock > 0;
    }

	
	public function variety()
	{
		return $this->belongsTo(Variety::class);
	}

	public function carts()
	{
		return $this->hasMany(Cart::class);
	}

	public function order_details()
	{
		return $this->hasMany(OrderDetail::class);
	}

	public function product_categories()
	{
		return $this->hasMany(ProductCategory::class);
	}

	public function product_features()
	{
		return $this->hasMany(ProductFeature::class);
	}



	public function variety_details()
	{
		return $this->belongsToMany(VarietyDetail::class, 'product_variety_details')
			->withPivot('id', 'price', 'discounted_price', 'stock', 'min', 'max', 'deleted_at')
			->withTimestamps();
	}

	public function reviews()
	{
		return $this->hasMany(Review::class);
	}
	public function accepted_reviews()
	{
		return $this->hasMany(Review::class)->where('is_show', 1);
	}

	public function wishlists()
	{
		return $this->hasMany(Wishlist::class);
	}

	public function tags(): MorphToMany
	{
		return $this->morphToMany(Tag::class, 'taggable');
	}

	public function galleries(): MorphToMany
	{
		return $this->morphToMany(Gallery::class, 'galleryable');
	}



	public function categories()
	{
		return $this->belongsToMany(Category::class, 'product_categories', 'product_id', 'category_id')->withTimestamps();
	}


	public static function generateUniqueCode(int $productId): string
	{
		$num = rand(10, 99);
		$randomString = str::random(3);
		return "$num$productId-$randomString";
	}


	protected static function booted()
	{
		static::created(function ($product) {
			$product->update([
				'code' => self::generateUniqueCode($product->id),
			]);
		});
	}

	public function avgRate()
	{
		return number_format($this->reviews()->avg('rate'), 1) ?? 0;
	}

	public function eachRate($rate)
	{
		$rates = $this->reviews()->where('rate', $rate)->count();
		if (!$rates) {
			return 0;
		} else {
			return round($rates / $this->reviews->count() * 100, 1);
		}
	}

	public function isOutOfStock()
	{
		return !$this->product_variety_details()->where('stock', '>', 0)->exists();
	}

	public function cardVariety($type)
	{
		$variety = $this->product_variety_details();
		if ($type == 'discount') {
			$variety = $variety
				->whereColumn('final_price', '<', 'price')
				->where('stock', '>', 0)
				->get()
				->sortBy('final_price')
				->first();

		} elseif ($type == 'low') {
			$variety = $variety
				->where('stock', '>', 0)
				->get()
				->sortBy('final_price')
				->first();

		} elseif ($type == 'high') {
			$variety = $variety
				->where('stock', '>', 0)
				->get()
				->sortByDesc('final_price')
				->first();
		}

		return $variety;
	}

	public function minFinalPrice()
	{
		 
		$min_price = $this->base_price;
		$product_variety_details  = $this->product_variants()->where('stock', '>', 0)->get();

		if(count($product_variety_details)>0){
			$base_variety_price = $this->product_variants()
			->where('stock', '>', 0)
			->min('price');
			$min_price = min([$this->base_price, $base_variety_price]);
		}
		return $min_price;
	}

	public function maxFinalPrice()
	{
		$max_price = $this->base_price;
		$product_variety_details  = $this->product_variants()->where('stock', '>', 0)->get();

		if(count($product_variety_details)>0){
			$base_variety_price = $this->product_variants()
			->where('stock', '>', 0)
			->max('price');
			$max_price = max([$this->base_price, $base_variety_price]);
		}
		return $max_price;
	}

	public function product_varieties(): HasMany
	{
		return $this->hasMany(ProductVariety::class);
	}

	public function product_variants(): HasMany
	{
		return $this->hasMany(ProductVariant::class);
	}

	public function product_variety_details(): HasMany
	{
		return $this->hasMany(ProductVarietyDetail::class);
	}
}
