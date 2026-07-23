<?php

namespace App\Models;

use App\Enums\SpyPlayerRole;
use App\Enums\SpyRevealStatus;
use App\Models\Concerns\HasPublicUlid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpyGameRoundPlayer extends Model
{
    use HasFactory;
    use HasPublicUlid;

    protected $table = 'spy_game_round_players';

    protected $fillable = [
        'game_round_id',
        'game_player_id',
        'role',
        'reveal_order',
        'reveal_status',
        'revealed_at',
        'acknowledged_at',
        'score',
    ];

    protected function casts(): array
    {
        return [
            'role' => SpyPlayerRole::class,
            'reveal_status' => SpyRevealStatus::class,
            'reveal_order' => 'integer',
            'score' => 'integer',
            'revealed_at' => 'datetime',
            'acknowledged_at' => 'datetime',
        ];
    }

    public function round(): BelongsTo
    {
        return $this->belongsTo(
            SpyGameRound::class,
            'game_round_id'
        );
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(
            SpyGamePlayer::class,
            'game_player_id'
        );
    }
}