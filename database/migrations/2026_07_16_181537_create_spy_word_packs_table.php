<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('spy_word_packs', function (Blueprint $table): void {
            $table->id();

            $table->ulid('public_id')->unique();

            $table->foreignId('owner_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title', 100);
            $table->string('slug', 120)->unique();

            $table->string('locale', 10)->default('fa');
            $table->text('description')->nullable();

            /*
             * system: بسته‌های اصلی سیستم
             * public: بسته‌های عمومی کاربران
             * private: بسته‌های شخصی
             */
            $table->string('visibility', 20)->default('system');

            $table->boolean('is_active')->default(true);
            $table->boolean('is_premium')->default(false);

            /*
             * فقط برای تنظیماتی که قرار نیست روی آن‌ها
             * جست‌وجو یا مرتب‌سازی انجام شود.
             */
            $table->json('settings')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(
                ['is_active', 'locale'],
                'spy_word_packs_active_locale_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spy_word_packs');
    }
};