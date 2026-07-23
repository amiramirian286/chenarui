<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spy_games', function (Blueprint $table): void {
            $table->id();

            /*
             * شناسه قابل استفاده در URL.
             * ID عددی داخلی را در URL نمایش نمی‌دهیم.
             */
            $table->ulid('public_id')->unique();

            $table->foreignId('owner_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('word_pack_id')
                ->nullable()
                ->constrained('spy_word_packs')
                ->nullOnDelete();

            /*
             * خود Token در Session قرار می‌گیرد و فقط Hash آن
             * داخل دیتابیس ذخیره می‌شود.
             */
            $table->char('access_token_hash', 64)->unique();

            $table->string('mode', 32)->default('single_device');
            $table->string('status', 32)->default('setup');

            $table->unsignedTinyInteger('spy_count')->default(1);

            /*
             * حداقل تعداد راندی که یک جاسوس نباید دوباره
             * انتخاب شود.
             */
            $table->unsignedTinyInteger('spy_cooldown_rounds')
                ->default(1);

            $table->unsignedSmallInteger('round_duration_seconds')
                ->default(480);

            /*
             * صفر یعنی هنوز هیچ راندی ساخته نشده است.
             */
            $table->unsignedSmallInteger('current_round_number')
                ->default(0);

            /*
             * گزینه‌های توسعه‌ای که Query روی آن‌ها نداریم.
             */
            $table->json('settings')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamp('last_activity_at')->nullable();

            $table->timestamps();

            $table->index(
                ['status', 'last_activity_at'],
                'spy_games_status_activity_idx'
            );

            $table->index(
                ['owner_user_id', 'created_at'],
                'spy_games_owner_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spy_games');
    }
};