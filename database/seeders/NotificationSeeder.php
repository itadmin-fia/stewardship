<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

        Notification::create([
            'name' => 'Hotlunch',
            'staff' => true,
            'student' => true,
            'guardian' => true,
            'caterer' => false,
        ]);

       
    }
}
