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
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('link');
            $table->string('application_link')->nullable();
            $table->string('image_path');
            $table->longText('short_descriptions');
            $table->longText('descriptions')->nullable();
            $table->string('goal')->nullable();
            $table->string('technical_info')->nullable();
            $table->string('customer_name')->nullable();
            $table->longText('customer_service')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
