<?php

use App\Models\Category;
use App\Models\Department;
use App\Models\PurchaseOrder;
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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Department::class, 'department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('description');
            $table->timestamp('date')->useCurrent();
            $table->string('supplier');
            $table->timestamps();
        });

        Schema::create('purchase_order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(PurchaseOrder::class, 'purchaser_order_id')->constrained()->cascadeOnDelete();
            $table->integer('qty');
            $table->string('item_description');
            $table->integer('amount');
            $table->timestamp('date_required')->useCurrent();
            $table->foreignIdFor(Category::class, 'priority_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('account');
            $table->foreignIdFor(Category::class, 'status_id')->nullable()->constrained('categories')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('purchase_order_details');
    }
};
