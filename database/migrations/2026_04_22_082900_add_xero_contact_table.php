<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Console\Output\ConsoleOutput;
use App\Http\Controllers\XeroApiController;
use App\Models\XeroApi;
use App\Helpers\DBHelper;

return new class extends Migration
{
    public function up(): void
    {
        // Double Run Protection
        Schema::dropIfExists('xero_contacts');

        $output = new ConsoleOutput();
        $output->writeln('<info>Adding Xero Contacts table and updating Purchase Orders...</info>');
        
        // 1. Create the Xero Contacts table with UUID
        Schema::create('xero_contacts', function (Blueprint $table) {
            $table->id();
            $table->uuid('contact_id')->unique(); // Using UUID type
            $table->string('name'); 
            $table->boolean('contact_status')->default(true); 
            $table->timestamps();
        });

        $output->writeln("<info>Gettimg Xero Contacts via API.</info>");
        $xero_contacts = new XeroApiController()->get_contacts(); 
        if($xero_contacts !== XeroApi::reAuth)
        {
            $record_count = count($xero_contacts);
            $output->writeln("<info>{$record_count} Xero Contacts Fetched, using Bulk Table Insert to send to DB</info>");

            $ret = DBHelper::BulkUpdateTable('xero_contacts', array_values($xero_contacts), ['contact_id', 'name', 'contact_status'], 'contact_id');

            $output->writeln("<info>{$ret['updated']} Xero Contacts Inserted with Bulk Table Insert</info>");            
        }
        else
        {
            $output->writeln("<error>Unable to contact XeroAPI with given config. Please check the site to enable this migration.</error>");
        }

        $output->writeln("<info>Attempting to add Purchase Orders Foreign Key</info>");

        // 2. Add the foreign key to purchase_orders
        Schema::table('purchase_orders', function (Blueprint $table) {
            // Note: Ensure xero_contact_id already exists in purchase_orders as a uuid type
            $table->foreign('xero_contact_id')
                  ->references('contact_id')
                  ->on('xero_contacts')
                  ->onDelete('set null');
        });

        $output->writeln("<info>Xero Contacts table added and Foreign Key applied successfully.</info>");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $output = new ConsoleOutput();
        $output->writeln('<info>Rolling Back Xero Contacts table and Foreign Key...</info>');

        // 1. Remove the Foreign Key from purchase_orders
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropForeign(['xero_contact_id']);
        });

        // 2. Drop the table
        Schema::dropIfExists('xero_contacts');

        $output->writeln("<info>Xero Contacts table and foreign key relationship removed.</info>");
    }
};