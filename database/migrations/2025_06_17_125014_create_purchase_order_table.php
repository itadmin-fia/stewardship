<?php

use App\Models\XeroAccount;
use App\Models\Category;
use App\Models\Department;
use App\Models\PurchaseOrder;
use App\Models\Staff;
use Database\Seeders\PriorityStatusSeeder;
use Database\Seeders\XeroAccountSeeder;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Seeder;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('xero_accounts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('code');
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
            $table->foreignIdFor(Category::class, 'priority_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignIdFor(Category::class, 'status_id')->nullable()->constrained('categories')->nullOnDelete();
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

        Schema::create('purchase_order_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(PurchaseOrder::class, 'purchase_order_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Staff::class, 'staff_id')->constrained()->cascadeOnDelete();
            $table->string('comment');
            $table->foreignIdFor(Category::class, 'status_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->timestamps();
        });

        $account_seeder = new XeroAccountSeeder();
        $account_seeder->run();      
        
        $status_seeder = new PriorityStatusSeeder();
        $status_seeder->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {   
        Schema::dropIfExists('purchase_order_details');
        Schema::dropIfExists('purchase_order_comments');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('xero_accounts');
    }
};
