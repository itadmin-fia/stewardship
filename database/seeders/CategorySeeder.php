<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

        Category::create([
            'type' => 'staff',
            'name' => 'Part Time supported Staff',
            'code' => 'PT',
        ]);

        Category::create([
            'type' => 'staff',
            'name' => 'Salaried Staff',
            'code' => 'SS',
        ]);

        Category::create([
            'type' => 'student',
            'name' => 'Kindergarten',
            'code' => 'KG',
        ]);

        Category::create([
            'type' => 'student',
            'name' => 'Elementary',
            'code' => 'ES',
        ]);

        Category::create([
            'type' => 'student',
            'name' => 'Middle School',
            'code' => 'MS',
        ]);

        Category::create([
            'type' => 'student',
            'name' => 'High School',
            'code' => 'HS',
        ]);

        Category::create([
            'type' => 'priority',
            'name' => 'High',
            'code' => 'HI',
        ]);

        Category::create([
            'type' => 'priority',
            'name' => 'Medium',
            'code' => 'MD',
        ]);

        Category::create([
            'type' => 'priority',
            'name' => 'Low',
            'code' => 'LO',
        ]);

        Category::create([
            'type' => 'status',
            'name' => 'Approval',
            'code' => 'AP',
        ]);

        Category::create([
            'type' => 'status',
            'name' => 'Ordered',
            'code' => 'OR',
        ]);

        Category::create([
            'type' => 'status',
            'name' => 'In-Progress',
            'code' => 'IP',
        ]);

        Category::create([
            'type' => 'priority',
            'name' => 'Complete',
            'code' => 'CO',
        ]);
    }
}
