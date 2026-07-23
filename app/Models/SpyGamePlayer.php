<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpyGamePlayer extends Model
{
    use HasFactory;
    use HasPublicUlid;

    protected $table = 'spy_game_players';

    protected $fillable = [
        'game_id',
        'name',
        'position',
        'is_active',
        'total_score',
        'spy_assignments_count',
        'last_spy_round_number',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_active' => 'boolean',
            'total_score' => 'integer',
            'spy_assignments_count' => 'integer',
            'last_spy_round_number' => 'integer',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(
            SpyGame::class,
            'game_id'
        );
    }

    public function roundAssignments(): HasMany
    {
        return $this->hasMany(
            SpyGameRoundPlayer::class,
            'game_player_id'
        );
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}