<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;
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
  Checking for Draft Status...');
        $exists = count(Category::where('name', 'Draft')->pluck('id')->toArray()) > 0;
        if($exists === false)
        {
            $output->writeln('  Adding Draft Status...');

            Category::create([
                'type' => 'status',
                'name' => 'Draft',
                'code' => 'DR',
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $output = new ConsoleOutput();
        $output->writeln('
  Checking for Draft Status...');
        $exists = Category::where('name', 'Draft')->pluck('id')->toArray();
        if(count($exists) > 0 === true)
        {
            $output->writeln('  Removing Draft Status...');

            Category::destroy($exists);
        }
    }
};