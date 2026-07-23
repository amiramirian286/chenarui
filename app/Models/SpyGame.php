<?php

namespace App\Models;

use App\Enums\SpyGameStatus;
use App\Models\Concerns\HasPublicUlid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SpyGame extends Model
{
    use HasFactory;
    use HasPublicUlid;

    protected $table = 'spy_games';

    protected $fillable = [
        'word_pack_id',
        'status',
        'spy_count',
        'spy_cooldown_rounds',
        'round_duration_seconds',
        'current_round_number',
        'settings',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => SpyGameStatus::class,
            'spy_count' => 'integer',
            'spy_cooldown_rounds' => 'integer',
            'round_duration_seconds' => 'integer',
            'current_round_number' => 'integer',
            'settings' => 'array',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function wordPack(): BelongsTo
    {
        return $this->belongsTo(
            SpyWordPack::class,
            'word_pack_id'
        );
    }

    public function players(): HasMany
    {
        return $this->hasMany(
            SpyGamePlayer::class,
            'game_id'
        )->orderBy('position');
    }

    public function activePlayers(): HasMany
    {
        return $this->hasMany(
            SpyGamePlayer::class,
            'game_id'
        )
            ->where('is_active', true)
            ->orderBy('position');
    }

    public function rounds(): HasMany
    {
        return $this->hasMany(
            SpyGameRound::class,
            'game_id'
        )->orderBy('round_number');
    }

    public function latestRound(): HasOne
    {
        return $this->hasOne(
            SpyGameRound::class,
            'game_id'
        )->ofMany('round_number', 'max');
    }
}