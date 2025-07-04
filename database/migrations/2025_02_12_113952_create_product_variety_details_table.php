<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use phpDocumentor\Reflection\Types\Nullable;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_variety_details', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            $table->unsignedBigInteger('variety_detail_id');
            $table->foreign('variety_detail_id')->references('id')->on('variety_details')->onDelete('cascade');
            
            $table->bigInteger('price');
            $table->bigInteger('discounted_price')->nullable();
            $table->bigInteger('final_price')->nullable();

            $table->integer('stock')->default(0);
            
            $table->integer('min')->default(1);
            $table->integer('max')->default(2);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variety_details');
    }
};
