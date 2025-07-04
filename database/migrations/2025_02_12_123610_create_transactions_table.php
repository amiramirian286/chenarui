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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->unsignedBigInteger('order_id')->nullable();
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');

            $table->bigInteger('price')->nullable();

            $table->string('referenceId')->nullable();
            $table->integer('type')->nullable()->comment('1:wallet_sharzh,/ 2:wallet_payment,/ 3:direct_payment,/ 4:admin_cashBack,/ 5:admin_sharzh+ / 6:admin_decrease_wallet');
            $table->integer('status')->nullable()->comment('100:success / -200:failed / 0:unknown ');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
