<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletingScope;
/**
 * Class Blog
 * 
 * @property int $id
 * @property string $title
 * @property int $category_id
 * @property string|null $audio_path
 * @property string|null $video_path
 * @property string|null $image_path
 * @property string|null $document_path
 * @property string $short_des
 * @property string $des
 * @property string|null $meta
 * @property string $lang
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Category $category
 *
 * @package App\Models
 */
class Blog extends Model
{
    use SoftDeletes;

    protected $table = 'blogs';

	protected $casts = [
    	'category_id'   => 'int',
    	'meta_keywords' => 'array',
    	'meta_faq'      => 'array',
	];


    protected $fillable = [
        'title',
        'category_id',
        'audio_path',
        'video_path',
        'image_path',
        'document_path',
        'short_des',
        'des',
        'meta',
        'lang',
        'impo',
        'alt',
        'is_popular',
        'slug', // ← این را اضافه کردیم

		  // فیلدهای جدید سئو
    'meta_title',
    'meta_description',
    'meta_keywords',
    'meta_faq',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class)->withoutGlobalScope(SoftDeletingScope::class);
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    // لینک خودکار بر اساس وجود یا عدم وجود اسلاگ
    public function getUrlAttribute()
    {
        if ($this->slug) {
            return url("/blog-detail/{$this->id}/{$this->slug}");
        }

        return url("/blog-detail/{$this->id}");
    }
}
