<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('spy_game_rounds', function (Blueprint $table): void {
            $table->id();

            $table->ulid('public_id')->unique();

            $table->foreignId('game_id')
                ->constrained('spy_games')
                ->cascadeOnDelete();

            $table->foreignId('word_pack_id')
                ->nullable()
                ->constrained('spy_word_packs')
                ->nullOnDelete();

            $table->foreignId('word_id')
                ->nullable()
                ->constrained('spy_words')
                ->nullOnDelete();

            /*
             * حتی اگر متن کلمه در آینده ویرایش شود،
             * کلمه همان راند تغییر نمی‌کند.
             */
            $table->string('word_snapshot', 160);

            $table->unsignedSmallInteger('round_number');

            $table->string('status', 32)->default('preparing');

            /*
             * شماره ترتیب بازیکنی که اکنون اجازه مشاهده دارد.
             */
            $table->unsignedSmallInteger('reveal_cursor')->default(1);

            /*
             * Snapshot تنظیمات همان راند.
             */
            $table->unsignedTinyInteger('spy_count');
            $table->unsignedSmallInteger('duration_seconds');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['game_id', 'round_number'],
                'spy_game_rounds_game_number_uq'
            );

            $table->index(
                ['game_id', 'status'],
                'spy_game_rounds_game_status_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spy_game_rounds');
    }
};