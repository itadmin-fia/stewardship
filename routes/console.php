<?php

use App\Jobs\SendMenuNotificationToCaterer;
use App\Models\Menu;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Friday 4pm Send caterer notification for following week
Schedule::call(function () {
    
    $date = now('Asia/Manila')->format('Y-m-d');

    $startOfWeek = Carbon::parse($date)->addWeek()->startOfWeek()->startOfDay()->format('Y-m-d');
    $endOfWeek = Carbon::parse($date)->addWeek()->endOfWeek()->endOfDay()->format('Y-m-d');

    foreach (Menu::whereDate('starts_at', '<=', $startOfWeek)->whereDate('ends_at', '>=', $endOfWeek)->get() as $menu) 
    {
        $menu->load([
            'cateringCompany.contact',
            'selectedMenuItems' => fn($q) => $q->where('date', '>=', $startOfWeek)->where('date', '<=', $endOfWeek)->orderBy('date', 'asc')->with('mealOrders.orderable', 'mealOrders.mealType')
        ]);
        
        SendMenuNotificationToCaterer::dispatch($menu, $menu->selectedMenuItems, $startOfWeek, Carbon::parse($endOfWeek)->addDay()->format('Y-m-d'));   
    }
    

})->weeklyOn(5, '16:00')->timezone('Asia/Manila');