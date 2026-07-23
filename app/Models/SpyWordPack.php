<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpyWordPack extends Model
{
    use HasFactory;
    use HasPublicUlid;

    protected $table = 'spy_word_packs';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function words(): HasMany
    {
        return $this->hasMany(
            SpyWord::class,
            'word_pack_id'
        );
    }

    public function games(): HasMany
    {
        return $this->hasMany(
            SpyGame::class,
            'word_pack_id'
        );
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}