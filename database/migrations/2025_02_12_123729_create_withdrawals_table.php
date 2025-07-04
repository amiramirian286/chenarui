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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->bigInteger('price');
            
            $table->integer('status')->default(0)->comment('0 dar hale barresi / 1 taeed dar daste anjam / 2 rad shode / 3 anjam shode ');

            $table->bigInteger('wallet')->nullable()->comment('موقع تعیین وضعیت توسط ادمین چه موجودی داشته');

            $table->text('response')->nullable();

            $table->string('file_path')->nullable()->comment('رسید از طرف ادمین');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
