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
            'name' => 'Regular ES',
            'code' => 'ES',
            'price' => 15500,
            'cost' => 12000,
        ]);

        MealType::create([
            'name' => 'Regular MS/HS',
            'code' => 'R',
            'price' => 20000,
            'cost' => 15000,
        ]);

        MealType::create([
            'name' => 'Hearty ES',
            'code' => 'EH',
            'price' => 18000,
            'cost' => 15000,
        ]);

        MealType::create([
            'name' => 'Hearty MS/HS',
            'code' => 'H',
            'price' => 23000,
            'cost' => 15000,
        ]);
    }
}
