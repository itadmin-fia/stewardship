<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CateringCompany;
use App\Models\Family;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $category = Category::create([
            'type' => 'staff',
            'name' => 'Full Time',
            'code' => 'FT',
        ]);

        $studentCategory = Category::create([
            'type' => 'student',
            'name' => 'Elementary School',
            'code' => 'ES',
        ]);

        $family = Family::create([
            'name' => 'Taylor'
        ]);

        $staff = Staff::create([
            'first_name' => 'Ben',
            'last_name' => 'Taylor',
            'category_id' => $category->id,
            'family_id' => $family->id
        ]);

        Student::create([
            'first_name' => 'Lyla-Grace',
            'last_name' => 'Taylor',
            'student_number' => 'test1234',
            'category_id' => $studentCategory->id,
            'family_id' => $family->id
        ]);

        User::create([
            'first_name' => 'Ben',
            'last_name' => 'Taylor',
            'email' => 'benantonytaylor@gmail.com',
            'password' => Hash::make('password'),
            'admin' => true,
            'staff_id' => $staff->id,
            'family_id' => $family->id,
        ]);

        User::create([
            'first_name' => 'Philip',
            'last_name' => 'Pacheco',
            'email' => 'business.mgr@fia.edu.ph',
            'password' => Hash::make('password'),
            'admin' => true
        ]);

        $this->call([
            MenuItemSeeder::class,
            CategorySeeder::class,
            MealTypeSeeder::class,
            PriorityStatusSeeder::class,
            XeroAccountSeeder::class,
        ]);


    }
}
