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
        Schema::create('feature_marketings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('marketing_service_id');
            $table->foreign('marketing_service_id')->references('id')->on('marketing_services')->onDelete('cascade');
            $table->string('title');
            $table->string('image_path');
            $table->longText('des');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feature_marketings');
    }
};
