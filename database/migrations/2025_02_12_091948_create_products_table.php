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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('fa_name')->nullable();
            $table->string('en_name')->nullable();
            $table->string('expire_date')->nullable();
            $table->string('code')->nullable();

            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');

            $table->unsignedBigInteger('variety_id');
            $table->foreign('variety_id')->references('id')->on('varieties')->onDelete('cascade');

            $table->string('audio_path')->nullable();
            $table->string('video_path')->nullable();
            $table->string('image_path')->nullable();
            $table->string('document_path')->nullable();
            
            $table->longText('short_des')->nullable();
            $table->longText('long_des')->nullable();
            $table->longText('review')->nullable(); /// توضیحات نقد و بررسی
            
            
            $table->longText('meta')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
