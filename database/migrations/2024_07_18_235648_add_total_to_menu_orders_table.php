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
        Schema::table('menu_orders', function (Blueprint $table) {
            $table->unsignedInteger('cost')->default(0);
            $table->unsignedInteger('credits')->default(0);
            $table->unsignedInteger('price')->default(0);
            $table->unsignedSmallInteger('meal_counts')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_orders', function (Blueprint $table) {
            //
        });
    }
};
