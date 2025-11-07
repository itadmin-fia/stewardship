<?php

use App\Models\XeroAccount;
use App\Models\Category;
use App\Models\Department;
use App\Models\Notification;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderApproval;
use App\Models\User;
use App\Models\Staff;
use Database\Seeders\PriorityStatusSeeder;
use Database\Seeders\XeroAccountSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Console\Output\ConsoleOutput;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $output = new ConsoleOutput();
        $output->writeln('
  Droppping tables if they exist...');
        Schema::disableForeignKeyConstraints();  
        Schema::dropIfExists('object_comments');
        Schema::dropIfExists('purchase_order_details');
        Schema::dropIfExists('purchase_order_approvals');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('xero_accounts');        
        DB::unprepared("TRUNCATE TABLE department_staff;");
        DB::unprepared("TRUNCATE TABLE departments;");   
        Schema::enableForeignKeyConstraints();

        $output->writeln('  Creating Tables with Schema...');
        Schema::create('xero_accounts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('code');
            $table->string('name');
            $table->foreignIdFor(Department::class, 'department_id')->constrained('departments')->cascadeOnDelete();
            $table->bigInteger('annual_budget');
            $table->bigInteger('used_budget');
            $table->timestamps();
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Department::class, 'department_id')->constrained('departments')->cascadeOnDelete();
            $table->string('description');
            $table->timestamp('date')->useCurrent();
            $table->timestamp('date_required')->useCurrent();
            $table->string('supplier');            
            $table->foreignIdFor(Category::class, 'priority_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignIdFor(Category::class, 'status_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignIdFor(User::class, 'user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('total', 10,2);    
            $table->timestamps();
        });

        Schema::create('purchase_order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(PurchaseOrder::class, 'purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->string('item_description');
            $table->integer('qty');            
            $table->decimal('price', 9,2);           
            $table->foreignIdFor(XeroAccount::class, 'xero_account_id')->nullable()->constrained('xero_accounts')->nullOnDelete();
            $table->foreignIdFor(Category::class, 'status_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->decimal('amount', 9,2);    
            $table->timestamps();
        });

        Schema::create('purchase_order_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Department::class, 'department_id')->constrained('departments')->cascadeOnDelete();
            $table->foreignIdFor(PurchaseOrder::class, 'purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'department_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignIdFor(Category::class, 'department_status_id')->constrained('categories')->cascadeOnDelete();
            $table->timestamp('date_department_approved')->nullable();
            $table->foreignIdFor(User::class, 'business_user_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Category::class, 'business_status_id')->constrained('categories')->cascadeOnDelete();
            $table->timestamp('date_business_approved')->nullable();
            $table->boolean('approved');
            $table->timestamps();
        });

        Schema::create('object_comments', function (Blueprint $table) {
            $table->id();
            $table->string('object_type');
            $table->integer('object_id');
            $table->string('comment');
            $table->foreignIdFor(User::class, 'user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::table('purchase_orders', function($table) {
            $table->foreignIdFor(PurchaseOrderApproval::class, 'approval_id')->nullable()->constrained('purchase_order_approvals');
        });    

        $account_seeder = new XeroAccountSeeder();
        $account_seeder->run();      
        
        $exists = count(Category::where('name', 'Complete')->pluck('id')->toArray()) > 0;
        if($exists === false)
        {
            $output->writeln('  Seeding Priority Statuses...');

            $status_seeder = new PriorityStatusSeeder();
            $status_seeder->run();
        }

        $output->writeln('  Removing known duplicate Staff Accounts...');
        //Removes known production duplicates
        Staff::destroy([31,75,61,73,8]);

        //Add Approval Record
        Notification::create([
            'name' => 'Approvals',
            'staff' => 1
        ]);

        $output->writeln('  Drop/Create sp_get_dept_heads');
        //Create the sproc to get department heads
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_get_dept_heads");
        DB::unprepared("
            CREATE PROCEDURE sp_get_dept_heads()
            BEGIN
                SELECT u.id, CONCAT(u.first_name, ' ', u.last_name) as full_name
                FROM users u 
                WHERE EXISTS(SELECT 1 from departments d WHERE COALESCE(d.acting_head_id, d.head_id) = u.staff_id)
                OR u.email = 'business.mgr@fia.edu.ph';
            END
        ");

        $output->writeln('  Drop/Create sp_get_dept_users');
        //Create the sproc to get department heads
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_get_dept_users");
        DB::unprepared("
            CREATE PROCEDURE sp_get_dept_users()
            BEGIN
                SELECT u.id as user_id, COALESCE(d.id, ds.department_id) as dept_id FROM users u
                LEFT JOIN departments d ON d.head_id = u.staff_id OR d.acting_head_id = u.staff_id
                LEFT JOIN department_staff ds ON ds.staff_id = u.staff_id
                order by COALESCE(d.id, ds.department_id) desc, u.id asc;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {   
        if(Schema::hasColumn('purchase_orders', 'approval_id'))
        {
            Schema::table('purchase_orders', function(Blueprint $table) {
                $table->dropForeign(['approval_id']);
                $table->dropColumn('approval_id');
            });  
        }
        Schema::dropIfExists('object_comments');
        Schema::dropIfExists('purchase_order_details');
        Schema::dropIfExists('purchase_order_approvals');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('xero_accounts');
        $notify = Notification::where('name', '=', 'Approvals')->first();
        if($notify != null)
            $notify->delete();
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_get_dept_heads;");
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_get_dept_users;");
    }
};
