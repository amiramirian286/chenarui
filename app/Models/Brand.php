<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Illuminate\Database\Eloquent\Builder;


/**
 * Class Brand
 * 
 * @property int $id
 * @property string $title
 * @property string $image_path
 * @property string|null $link
 * @property int $show_home
 * @property int $sort
 * @property string $lang
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|Product[] $products
 *
 * @package App\Models
 */
class Brand extends Model implements Sortable
{
	use SoftDeletes;
	use SortableTrait;

    public $sortable = [
        'order_column_name' => 'sort', 
        'sort_when_creating' => true,  
    ];
	protected $table = 'brands';

	protected $casts = [
		'show_home' => 'int',
		'sort' => 'int'
	];

	protected $fillable = [
		'title',
		'image_path',
		'link',
		'show_home',
		'sort',
		'lang'
	];

	public function products()
	{
		return $this->hasMany(Product::class);
	}
	
	public function has_products()
	{
		return Product::where('brand_id', $this->id )->exists();
	}


	public static function boot()
    {
        parent::boot();

        static::addGlobalScope('ordered', function (Builder $query) {
            $query->orderBy('sort');
        });
    }
}
