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
        Schema::create('wesite_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image_path');
            $table->unsignedBigInteger('template_category_id');
            $table->foreign('template_category_id')->references('id')->on('template_categories')->onDelete('cascade');
            $table->integer('like');
            $table->enum('type', ['wordpress', 'html']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wesite_templates');
    }
};
