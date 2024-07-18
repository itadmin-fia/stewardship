<?php

use App\Models\CateringCompany;
use App\Models\Menu;
use App\Models\MenuItem;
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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->date('starts_at');
            $table->date('ends_at');
            $table->boolean('disable_weekends')->default(1);
            $table->dateTime('notified_families_at')->nullable();
            $table->foreignIdFor(CateringCompany::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('selected_menu_items', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignIdFor(Menu::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(MenuItem::class)->constrained()->cascadeOnDelete();
            $table->text('description');
            $table->boolean('finalized')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
