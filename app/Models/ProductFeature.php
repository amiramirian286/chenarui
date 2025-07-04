<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductFeature
 * 
 * @property int $id
 * @property int $product_id
 * @property string|null $type
 * @property string|null $des
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Product $product
 *
 * @package App\Models
 */
class ProductFeature extends Model
{
	protected $table = 'product_features';

	protected $casts = [
		'product_id' => 'int'
	];

	protected $fillable = [
		'product_id',
		'type',
		'des'
	];

	public function product()
	{
		return $this->belongsTo(Product::class);
	}

	protected static function booted()
    {
        static::creating(function ($productFeature) {
            $exists = ProductFeature::where('product_id', $productFeature->product_id)
                                    ->where('type', $productFeature->type)
                                    ->first();
            
            if ($exists) {
				$exists->des = $productFeature->des;
				$exists->save();
				return false;
            }
        });
    }
}
