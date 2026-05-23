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
        Schema::table('portfolios', function (Blueprint $table) {
            $table->unsignedBigInteger('portfolio_category_id')->nullable();
            $table->foreign('portfolio_category_id')->references('id')->on('portfolio_categories')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropForeign('portfolio_category_id');
            $table->dropColumn('portfolio_category_id');
        });
    }
};
