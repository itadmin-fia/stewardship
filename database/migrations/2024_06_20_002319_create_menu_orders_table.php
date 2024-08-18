<?php

use App\Models\Family;
use App\Models\Menu;
use App\Models\MenuOrder;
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
        Schema::create('menu_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Menu::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Family::class)->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::table('meal_orders', function (Blueprint $table) {
            $table->foreignIdFor(MenuOrder::class)->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_orders');
    }
};
