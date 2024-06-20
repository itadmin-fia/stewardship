<?php

namespace Database\Seeders;

use App\Models\MealType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MealTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MealType::create([
            'name' => 'Elementary Regular',
            'code' => 'ER',
            'price' => 15500,
            'cost' => 15000,
        ]);

        MealType::create([
            'name' => 'Elementary Hardy',
            'code' => 'EH',
            'price' => 20000,
            'cost' => 18000,
        ]);

        MealType::create([
            'name' => 'Regular',
            'code' => 'R',
            'price' => 18000,
            'cost' => 20000,
        ]);

        MealType::create([
            'name' => 'Hardy',
            'code' => 'H',
            'price' => 23000,
            'cost' => 23000,
        ]);
    }
}
