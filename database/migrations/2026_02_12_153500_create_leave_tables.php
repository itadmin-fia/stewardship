<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Leave Types (Vacation, Sick, Paternity, etc.)
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Annual Leave"
            $table->string('slug')->unique();
            $table->decimal('default_allowance', 5, 2)->default(0); // Default days per year
            $table->boolean('requires_attachment')->default(false); // e.g., for Sick Leave
            $table->boolean('is_paid')->default(true);
            $table->boolean('allow_negative_balance')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Entitlements (What a specific user actually has for the year)
        Schema::create('leave_entitlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('leave_type_id')->constrained();
            $table->year('year');
            $table->decimal('allocated_days', 5, 2); // Base allocation
            $table->decimal('carried_over_days', 5, 2)->default(0); // From previous year
            $table->decimal('taken_days', 5, 2)->default(0);
            $table->decimal('manual_adjustment', 5, 2)->default(0); // For HR corrections
            $table->timestamps();

            $table->unique(['user_id', 'leave_type_id', 'year']);
        });

        // 3. Leave Requests
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('leave_type_id')->constrained();
            
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('total_days', 5, 2); // Calculated excluding holidays/weekends
            
            $table->boolean('is_half_day')->default(false);
            $table->enum('half_day_session', ['morning', 'afternoon'])->nullable();
            
            $table->text('reason')->nullable();
            $table->string('attachment_path')->nullable(); // For medical certs
            
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])
                  ->default('pending');
            
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('manager_note')->nullable(); // Reason for rejection or approval notes
            
            $table->timestamps();
            $table->softDeletes();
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