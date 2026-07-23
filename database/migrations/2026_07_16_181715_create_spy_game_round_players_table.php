<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'spy_game_round_players',
            function (Blueprint $table): void {
                $table->id();

                $table->ulid('public_id')->unique();

                $table->foreignId('game_round_id')
                    ->constrained('spy_game_rounds')
                    ->cascadeOnDelete();

                $table->foreignId('game_player_id')
                    ->constrained('spy_game_players')
                    ->cascadeOnDelete();

                $table->string('role', 20);

                /*
                 * ترتیب نمایش نقش ممکن است با seat_number
                 * یکسان یا متفاوت باشد.
                 */
                $table->unsignedSmallInteger('reveal_order');

                $table->string('reveal_status', 20)
                    ->default('pending');

                $table->timestamp('revealed_at')->nullable();
                $table->timestamp('acknowledged_at')->nullable();

                $table->integer('score')->default(0);

                $table->timestamps();

                $table->unique(
                    ['game_round_id', 'game_player_id'],
                    'spy_round_players_round_player_uq'
                );

                $table->unique(
                    ['game_round_id', 'reveal_order'],
                    'spy_round_players_round_order_uq'
                );

                $table->index(
                    ['game_round_id', 'reveal_status', 'reveal_order'],
                    'spy_round_players_reveal_idx'
                );

                $table->index(
                    ['game_player_id', 'role'],
                    'spy_round_players_player_role_idx'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('spy_game_round_players');
    }
};