<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Staff;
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
<info>Checking for leave_approver_id on departments...</info>');

        if (!Schema::hasColumn('departments', 'leave_approver_id')) {
            Schema::table('departments', function (Blueprint $table) {
                $table->foreignIdFor(Staff::class, 'leave_approver_id')
                    ->nullable()
                    ->constrained('staff')
                    ->nullOnDelete();
            });

            $output->writeln('<comment>Success: leave_approver_id column and foreign key added to departments table.</comment>');
        } else {
            $output->writeln('<comment>Note: leave_approver_id already exists. Skipping...</comment>');
        }

        if (!Schema::hasColumn('leave_types', 'color')) {
            Schema::table('leave_types', function (Blueprint $table) {
                // #000000 to #FFFFFF is 7 characters. 
                // Defaulting to a neutral blue/gray.
                $table->string('color', 7)->default('#3b82f6')->after('name');
            });

            $output->writeln('<comment>Success: color column added to leave_types table.</comment>');
        } else {
            $output->writeln('<comment>Note: color already exists on leave_types. Skipping...</comment>');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $output = new ConsoleOutput();
        $output->writeln('
<info>Rolling back leave_approver_id on departments...</info>');

        if (Schema::hasColumn('departments', 'leave_approver_id')) {
            Schema::table('departments', function (Blueprint $table) {
                // Drop the foreign key first, then the column
                $table->dropForeign(['leave_approver_id']);
                $table->dropColumn('leave_approver_id');
            });

            $output->writeln('<comment>Success: leave_approver_id column and foreign key dropped.</comment>');
        } else {
            $output->writeln('<comment>Note: leave_approver_id column not found. Nothing to drop.</comment>');
        }

        if (Schema::hasColumn('leave_types', 'color')) {
            Schema::table('leave_types', function (Blueprint $table) {
                // Drop the foreign key first, then the column
                $table->dropColumn('color');
            });

            $output->writeln('<comment>Success: color column dropped from leave_types.</comment>');
        } else {
            $output->writeln('<comment>Note: color column not found on leave_types. Nothing to drop.</comment>');
        }
    }
};