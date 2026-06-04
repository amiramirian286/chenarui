<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->string('meta_title')->nullable()->after('title');
        $table->text('meta_description')->nullable()->after('meta_title');
        $table->text('meta_keywords')->nullable()->after('meta_description'); // می‌تونیم بعداً به JSON هم تبدیلش کنیم
        $table->json('meta_faq')->nullable()->after('meta_keywords'); // برای سوالات پرتکرار
    });
}

public function down(): void
{
    Schema::table('blogs', function (Blueprint $table) {
        $table->dropColumn(['meta_title', 'meta_description', 'meta_keywords', 'meta_faq']);
    });
}

};
