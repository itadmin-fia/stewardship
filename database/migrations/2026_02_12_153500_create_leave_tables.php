<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\XeroAccount;
use App\Models\Category;
use App\Models\Department;
use App\Models\LeaveType;
use App\Models\Notification;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderApproval;
use App\Models\User;
use App\Models\Staff;

return new class extends Migration
{
    public function up(): void
    {
        // Double Run Protection
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('leave_entitlements');
        Schema::dropIfExists('leave_types');

        // 1. Leave Types (Vacation, Sick, Paternity, etc.)
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Annual Leave"
            $table->boolean('requires_attachment')->default(false); // e.g., for Sick Leave
            $table->boolean('is_paid')->default(true);
            $table->boolean('allow_negative_balance')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Entitlements (What a specific user actually has for the year)
        Schema::create('leave_entitlements', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class, 'user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignIdFor(LeaveType::class, 'leave_type_id')->constrained('leave_types');
            $table->year('year');
            $table->decimal('allocated_days', 5, 2); // Base allocation
            $table->decimal('carried_over_days', 5, 2)->default(0); // From previous year
            $table->decimal('taken_days', 5, 2)->default(0);
            $table->decimal('manual_adjustment', 5, 2)->default(0); // For HR corrections
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'leave_type_id', 'year']);
        });

        // 3. Leave Requests
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class, 'user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignIdFor(LeaveType::class, 'leave_type_id')->constrained('leave_types');
            
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('total_days', 5, 2); // Calculated excluding holidays/weekends
            
            $table->text('reason')->nullable();
            $table->string('attachment_path')->nullable(); // For medical certs
            
            $table->foreignIdFor(Category::class, 'status_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignIdFor(User::class, 'department_user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('date_approved')->nullable();
            $table->boolean('approved');
            
            $table->timestamps();
        });

        // 4. Public Holidays (To calculate actual working days taken)
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('holiday_date')->unique();
            $table->boolean('is_recurring')->default(false); // If it happens same date every year
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('leave_entitlements');
        Schema::dropIfExists('leave_types');
    }
};