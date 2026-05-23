<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('product_variety_details', function (Blueprint $table) {
            $table->bigInteger('price')->nullable()->change();
            $table->dropSoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('product_variety_details')
            ->whereNull('price')
            ->update(['price' => 0]); // یا هر مقدار پیش‌فرض دیگر

        Schema::table('product_variety_details', function (Blueprint $table) {
            $table->bigInteger('price')->nullable(false)->change();
            $table->softDeletes();
        });

    }
};
