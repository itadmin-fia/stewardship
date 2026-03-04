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
Creating Attachments Tables with Schema...');        
    
        Schema::dropIfExists('object_attachments');
        Schema::create('object_attachments', function (Blueprint $table) {
            $table->id();
            $table->string('object_type', 20);
            $table->integer('object_id');
            $table->string('name', 50);
            $table->string('google_file_id', 60)->unique();
            $table->foreignIdFor(User::class, 'user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });    
        Schema::table('object_comments', function (Blueprint $table) {
            // Reduces the length of object_type to 20 characters
            $table->string('object_type', 20)->change();
        });
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->string('description', 50)->change();
        });
        Schema::table('purchase_order_details', function (Blueprint $table) {
            $table->string('item_description', 50)->change();
        });
    }

        /**
     * Reverse the migrations.
     */
    public function down(): void
    {   
        $output = new ConsoleOutput();

        $output->writeln('
Dropping Attachments Tables with Schema...');       
        Schema::dropIfExists('object_attachments');

        Schema::table('object_comments', function (Blueprint $table) {
            // Reduces the length of object_type to 20 characters
            $table->string('object_type')->change();
        });
        Schema::table('purchase_orders', function (Blueprint $table) {
            // Reduces the length of object_type to 20 characters
            $table->string('description')->change();
        });
        Schema::table('purchase_order_details', function (Blueprint $table) {
            // Reduces the length of object_type to 20 characters
            $table->string('item_description')->change();
        });
    }
};