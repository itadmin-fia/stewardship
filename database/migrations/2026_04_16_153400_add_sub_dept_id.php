<?php

use App\Models\Department;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Support\Facades\DB;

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

        $output->writeln('  Drop/Create sp_get_dept_users');
        //Create the sproc to get department heads
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_get_dept_users");
        DB::unprepared("
            CREATE PROCEDURE sp_get_dept_users(IN p_mode INT)
            BEGIN
                SET p_mode = IFNULL(p_mode, 0);
                SELECT 
                    u.id AS user_id, 
                    CASE 
                        WHEN p_mode = 0 THEN d.id 
                        ELSE COALESCE(d.sub_department_id, d.id) 
                    END AS dept_id 
                FROM users u
                LEFT JOIN department_staff ds ON ds.staff_id = u.staff_id
                LEFT JOIN departments d ON d.head_id = u.staff_id 
                    OR d.acting_head_id = u.staff_id 
                    OR ds.department_id = d.id                
                ORDER BY 
                    CASE 
                        WHEN p_mode = 0 THEN d.id 
                        ELSE COALESCE(d.sub_department_id, d.id) 
                    END DESC, 
                    u.id ASC;
            END
        ");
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
};