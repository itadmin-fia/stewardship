<?php

use App\Models\BaseApi;
use App\Models\XeroApi;
use App\Models\GoogleApi;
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
        
        $xero_api = DB::select("select token, expires, refresh_token, refresh_expires from xero_apis");
        if(count($xero_api) === 1)
        {
            $output->writeln('
  Creating Tables with Schema...');        
        
            Schema::dropIfExists('apis');
            Schema::create('apis', function (Blueprint $table) {
                $table->id();
                $table->string('api');
                $table->text('token')->nullable();
                $table->timestamp('expires')->nullable();
                $table->string('refresh_token')->nullable();
                $table->timestamp('refresh_expires')->nullable();
                $table->timestamps();
            });

            $output->writeln('  Copying Xero Api to Application Api Schema...');
            XeroApi::create([
                'token' => $xero_api[0]->token,
                'expires' => $xero_api[0]->expires,
                'refresh_token' => $xero_api[0]->refresh_token,
                'refresh_expires' => $xero_api[0]->refresh_expires,
            ]);
            GoogleApi::create([
                'token' => null,
                'expires' => null,
                'refresh_token' => null,
                'refresh_expires' => null,
            ]);

            $output->writeln('  Dropping Tables with Schema...');
            Schema::dropIfExists('xero_apis');
        }
        else
        {
            throw new Exception("Couldn't find Xero Api Credentials to Preserve.");
        }        
    }

        /**
     * Reverse the migrations.
     */
    public function down(): void
    {   
        $output = new ConsoleOutput();

        $base_api = DB::select("select token, expires, refresh_token, refresh_expires, created_at, updated_at from apis where api = 'xero'");
        if(count($base_api) === 1)
        {
            $output->writeln('
  Re-Creating Tables with Schema...');       
            Schema::create('xero_apis', function (Blueprint $table) {
                $table->id();
                $table->text('token')->nullable();
                $table->timestamp('expires')->nullable();
                $table->string('refresh_token')->nullable();
                $table->timestamp('refresh_expires')->nullable();
                $table->timestamps();
            });
            DB::table('xero_apis')->insert([
                'token' => $base_api[0]->token,
                'expires' => $base_api[0]->expires,
                'refresh_token' => $base_api[0]->refresh_token,
                'refresh_expires' => $base_api[0]->refresh_expires,
                'created_at' => $base_api[0]->created_at,
                'updated_at' => $base_api[0]->updated_at,
            ]);
            
            Schema::dropIfExists('apis');
        }
        else
        {
            throw new Exception("Couldn't find Xero Api Credentials to Preserve.");
        }  
    }
};