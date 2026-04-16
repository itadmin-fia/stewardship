<?php

use App\Models\Department;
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
<info>Checking for sub_department_id on departments...</info>');

        if (!Schema::hasColumn('departments', 'sub_department_id')) {
            Schema::table('departments', function (Blueprint $table) {
                $table->foreignIdFor(Department::class, 'sub_department_id')
                    ->nullable()
                    ->constrained('departments')
                    ->nullOnDelete();
            });

            $output->writeln('<comment>Success: sub_department_id column and foreign key added to departments table.</comment>');
        } else {
            $output->writeln('<comment>Note: sub_department_id already exists. Skipping...</comment>');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $output = new ConsoleOutput();
        $output->writeln('
<info>Rolling back sub_department_id on departments...</info>');

        if (Schema::hasColumn('departments', 'sub_department_id')) {
            Schema::table('departments', function (Blueprint $table) {
                // Drop the foreign key first, then the column
                $table->dropForeign(['sub_department_id']);
                $table->dropColumn('sub_department_id');
            });

            $output->writeln('<comment>Success: sub_department_id column and foreign key dropped.</comment>');
        } else {
            $output->writeln('<comment>Note: sub_department_id column not found. Nothing to drop.</comment>');
        }
    }
};