<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('spy_game_players', function (Blueprint $table): void {
            $table->id();

            $table->ulid('public_id')->unique();

            $table->foreignId('game_id')
                ->constrained('spy_games')
                ->cascadeOnDelete();

            /*
             * فعلاً null است چون بازی بدون ثبت‌نام انجام می‌شود.
             * بعداً در حالت آنلاین استفاده خواهد شد.
             */
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('name', 60);

            $table->unsignedSmallInteger('seat_number');

            $table->string('status', 20)->default('active');

            $table->integer('total_score')->default(0);

            /*
             * این دو ستون برای انتخاب عادلانه جاسوس هستند.
             * منبع اصلی همچنان round_players است، ولی این‌ها
             * آمار Cache‌شده و بهینه هستند.
             */
            $table->unsignedSmallInteger('spy_assignments_count')
                ->default(0);

            $table->unsignedSmallInteger('last_spy_round_number')
                ->nullable();

            $table->timestamp('joined_at')->nullable();
            $table->timestamp('left_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['game_id', 'seat_number'],
                'spy_game_players_game_seat_uq'
            );

            $table->index(
                ['game_id', 'status', 'seat_number'],
                'spy_game_players_game_status_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spy_game_players');
    }
};