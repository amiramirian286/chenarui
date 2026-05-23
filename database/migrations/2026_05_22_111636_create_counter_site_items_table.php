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
        Schema::create('counter_site_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('website_service_id');
            $table->foreign('website_service_id')->references('id')->on('website_services')->onDelete('cascade');
            $table->string('title');
            $table->string('value');
            $table->string('counter_color');
            $table->longText('des');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('counter_site_items');
    }
};
