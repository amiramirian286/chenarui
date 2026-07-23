<?php

namespace App\Models;

use App\Enums\SpyRoundStatus;
use App\Models\Concerns\HasPublicUlid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpyGameRound extends Model
{
    use HasFactory;
    use HasPublicUlid;

    protected $table = 'spy_game_rounds';

    protected $fillable = [
        'game_id',
        'word_pack_id',
        'word_id',
        'word_snapshot',
        'round_number',
        'status',
        'reveal_cursor',
        'spy_count',
        'duration_seconds',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => SpyRoundStatus::class,
            'round_number' => 'integer',
            'reveal_cursor' => 'integer',
            'spy_count' => 'integer',
            'duration_seconds' => 'integer',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(
            SpyGame::class,
            'game_id'
        );
    }

    public function wordPack(): BelongsTo
    {
        return $this->belongsTo(
            SpyWordPack::class,
            'word_pack_id'
        );
    }

    public function word(): BelongsTo
    {
        return $this->belongsTo(
            SpyWord::class,
            'word_id'
        );
    }

    public function playerAssignments(): HasMany
    {
        return $this->hasMany(
            SpyGameRoundPlayer::class,
            'game_round_id'
        )->orderBy('reveal_order');
    }

    public function pendingPlayerAssignments(): HasMany
    {
        return $this->hasMany(
            SpyGameRoundPlayer::class,
            'game_round_id'
        )
            ->where('reveal_status', 'pending')
            ->orderBy('reveal_order');
    }
}