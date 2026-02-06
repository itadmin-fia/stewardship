<?php

use App\Models\XeroApi;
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
        Schema::dropIfExists('xero_credentials');
        Schema::dropIfExists('xero_api');
        Schema::dropIfExists('xero_apis');

        $output->writeln('  Creating Tables with Schema...');
        Schema::create('xero_apis', function (Blueprint $table) {
            $table->id();
            $table->text('token')->nullable();
            $table->timestamp('expires')->nullable();
            $table->string('refresh_token')->nullable();
            $table->timestamp('refresh_expires')->nullable();
            $table->timestamps();
        });

        if(!Schema::hasColumn('purchase_orders', 'xero_invoice_id')){
            Schema::table('purchase_orders', function (Blueprint $table){
                $table->uuid('xero_invoice_id')->nullable();
            });
        }
        if(Schema::hasColumn('purchase_orders', 'supplier')){
            Schema::table('purchase_orders', function (Blueprint $table){
                $table->dropColumn('supplier');
                $table->uuid('xero_contact_id')->nullable();
            });
        }
        if(!Schema::hasColumn('xero_accounts', 'pending_budget')){
            Schema::table('xero_accounts', function (Blueprint $table){
                $table->bigInteger('pending_budget');
            });
        }

        XeroApi::create([
            'token' => null,
            'expires' => null,
            'refresh_token' => null,
            'refresh_expires' => null,
        ]);
    }

        /**
     * Reverse the migrations.
     */
    public function down(): void
    {   
        Schema::dropIfExists('xero_credentials');
        Schema::dropIfExists('xero_api');
        Schema::dropIfExists('xero_apis');
    }
};