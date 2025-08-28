<?php

use App\Models\XeroAccount;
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
        Schema::create('xero_accounts', function (Blueprint $table) {
            $table->id();
            $table->integer('code');
            $table->string('name');
            $table->string('type');
            $table->string('tax_code');
            $table->timestamps();
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Department::class, 'department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('description');
            $table->timestamp('date')->useCurrent();
            $table->timestamp('date_required')->useCurrent();
            $table->string('supplier');
            $table->foreignIdFor(Category::class, 'status_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignIdFor(Category::class, 'priority_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('purchase_order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(PurchaseOrder::class, 'purchase_order_id')->constrained()->cascadeOnDelete();
            $table->integer('qty');
            $table->string('item_description');
            $table->integer('amount');           
            $table->foreignIdFor(XeroAccount::class, 'xero_account_id')->nullable()->constrained('xero_accounts')->nullOnDelete();
            $table->foreignIdFor(Category::class, 'status_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {        
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('purchase_order_details');
        Schema::dropIfExists('xero_accounts');
    }
};
