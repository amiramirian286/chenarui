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
        Schema::create('application_services', function (Blueprint $table) {
            $table->id();
            $table->string('main_banner')->nullable();
            $table->string('mockup')->nullable();
            $table->string('second_banner')->nullable();
            $table->string('third_banner')->nullable();
            $table->longText('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_services');
    }
};
