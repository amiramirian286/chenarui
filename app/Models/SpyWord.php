<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpyWord extends Model
{
    use HasFactory;
    use HasPublicUlid;

    protected $table = 'spy_words';

    protected $fillable = [
        'word_pack_id',
        'title',
        'normalized_title',
        'difficulty',
        'weight',
        'is_active',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'difficulty' => 'integer',
            'weight' => 'integer',
            'is_active' => 'boolean',
            'metadata' => 'array',
        ];
    }

    public function wordPack(): BelongsTo
    {
        return $this->belongsTo(
            SpyWordPack::class,
            'word_pack_id'
        );
    }

    public function rounds(): HasMany
    {
        return $this->hasMany(
            SpyGameRound::class,
            'word_id'
        );
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}