<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spy_words', function (Blueprint $table): void {
            $table->id();

            $table->ulid('public_id')->unique();

            $table->foreignId('word_pack_id')
                ->constrained('spy_word_packs')
                ->restrictOnDelete();

            $table->string('title', 160);

            /*
             * نسخه نرمال‌شده برای جلوگیری از ثبت مواردی مثل:
             * بیمارستان
             * بیمارستان‌
             * بيمارستان
             */
            $table->string('normalized_title', 160);

            $table->unsignedTinyInteger('difficulty')->default(1);

            /*
             * بعداً می‌توان بعضی کلمات را با احتمال بیشتری
             * در انتخاب تصادفی وارد کرد.
             */
            $table->unsignedSmallInteger('weight')->default(100);

            $table->boolean('is_active')->default(true);

            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['word_pack_id', 'normalized_title'],
                'spy_words_pack_normalized_uq'
            );

            $table->index(
                ['word_pack_id', 'is_active'],
                'spy_words_pack_active_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spy_words');
    }
};