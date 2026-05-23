<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Category
 * 
 * @property int $id
 * @property string $title
 * @property int|null $parent_id
 * @property string $image_path
 * @property int $has_subcategory
 * @property int $show_home
 * @property int $show_menu
 * @property int $sort
 * @property string $lang
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Category|null $category
 * @property Collection|Blog[] $blogs
 * @property Collection|Category[] $categories
 * @property Collection|ProductCategory[] $product_categories
 *
 * @package App\Models
 */
class Category extends Model implements Sortable
{
	use SoftDeletes;

	use SortableTrait;

    public $sortable = [
        'order_column_name' => 'sort', 
        'sort_when_creating' => true,  
    ];


	protected $table = 'categories';

	protected $casts = [
		'parent_id' => 'int',
		'has_subcategory' => 'int',
		'show_home' => 'int',
		'show_menu' => 'int',
		'sort' => 'int'
	];

	protected $fillable = [
		'title',
		'parent_id',
		'image_path',
		'has_subcategory',
		'show_home',
		'show_menu',
		'sort',
		'lang'
	];

	public function category()
	{
		return $this->belongsTo(Category::class, 'parent_id');
	}

	public function blogs()
	{
		return $this->hasMany(Blog::class);
	}

	public function categories()
	{
		return $this->hasMany(Category::class, 'parent_id');
	}

	public function product_categories()
	{
		return $this->hasMany(ProductCategory::class);
	}







	public function products()
	{
		return $this->belongsToMany(Product::class, 'product_categories', 'category_id', 'product_id')->withTimestamps();
	}
	
	public function getAllChildrenIds()
	{
		$ids = DB::select("
            WITH RECURSIVE category_tree AS (
                SELECT id FROM categories WHERE id = ?
                UNION ALL
                SELECT c.id FROM categories c INNER JOIN category_tree ct ON c.parent_id = ct.id
            )
            SELECT id FROM category_tree
        ", [$this->id]);

		return collect($ids)->pluck('id')->toArray();
	}

	public function allProducts()
	{
		$categoryIds = $this->getAllChildrenIds();

		return Product::whereHas('categories', function ($query) use ($categoryIds) {
			$query->whereIn('category_id', $categoryIds);
		});
	}
	public function allWebProducts()
	{
		$categoryIds = $this->getAllChildrenIds();

		return WebProduct::whereIn('category_id', $categoryIds);
	}
	public function parent()
	{
		return $this->belongsTo(Category::class, 'parent_id',);
	}

	public function children()
	{
		return $this->hasMany(Category::class, 'parent_id');
	}


	public static function boot()
    {
        parent::boot();

        static::addGlobalScope('ordered', function (Builder $query) {
            $query->orderBy('sort');
        });


        static::deleting(function ($category) {
            // حذف رکوردهای مرتبط در `product_category`
            ProductCategory::where('category_id', $category->id)->delete();
        });
    }
}
