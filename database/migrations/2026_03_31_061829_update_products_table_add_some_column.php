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
        Schema::table('products', function (Blueprint $table) {
            $table->bigInteger('base_price')->comment('قیمت پایه برای خدمات بی تنوع')->after('variety_id')->nullable();
            $table->integer('base_stock')->default(0)->after('base_price');
            $table->integer('base_max_order')->default(1)->after('base_stock');
            $table->integer('discount_percent')->default(0)->after('base_max_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['base_price', 'base_stock', 'base_max_order', 'discount_percent']);
        });
    }
};
