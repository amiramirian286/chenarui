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
        Schema::table('wesite_templates', function (Blueprint $table) {
            $table->string('demo_link')->nullable()->after('title');
            $table->string('dl_link')->nullable()->after('demo_link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wesite_templates', function (Blueprint $table) {
            $table->dropColumn(['demo_link','dl_link']);
        });
    }
};
