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
        Schema::create('wesite_template_features', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image_path');
            $table->longText('des');
            $table->enum('type', ['wordpress', 'html']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wesite_template_features');
    }
};
