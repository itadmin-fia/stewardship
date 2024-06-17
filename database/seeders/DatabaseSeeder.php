<?php

namespace Database\Seeders;

use App\Models\CateringCompany;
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

        User::create([
            'first_name' => 'Ben',
            'last_name' => 'Taylor',
            'email' => 'benantonytaylor@gmail.com',
            'password' => Hash::make('password'),
            'admin' => true
        ]);

        User::create([
            'first_name' => 'Philip',
            'last_name' => 'Pacheco',
            'email' => 'business.mgr@fia.edu.ph',
            'password' => Hash::make('password'),
            'admin' => true
        ]);

        CateringCompany::create([
            'name' => 'Claribe',
            'slug' => 'claribel',
        ]);
    }
}
