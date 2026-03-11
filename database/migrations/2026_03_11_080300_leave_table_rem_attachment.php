<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Console\Output\ConsoleOutput;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $output = new ConsoleOutput();
        
        $output->writeln('
Dropping attachment_path from leave_requests table if it exists...');        
    
        if (Schema::hasColumn('leave_requests', 'attachment_path')) {
            Schema::table('leave_requests', function (Blueprint $table) {
                $table->dropColumn('attachment_path');
            });
        }
    }

        /**
     * Reverse the migrations.
     */
    public function down(): void
    {   

    }
};