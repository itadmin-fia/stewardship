<?php

use App\Models\Family;
use App\Models\MealType;
use App\Models\SelectedMenuItem;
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
        Schema::create('meal_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(SelectedMenuItem::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Family::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(MealType::class)->constrained()->cascadeOnDelete();
            $table->morphs('orderable');
            $table->boolean('supplied');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_orders');
    }
};
