<?php

namespace App\Console\Commands;

use App\Jobs\SendMenuNotificationToCaterer;
use App\Models\Menu;
use Carbon\Carbon;
use Illuminate\Console\Command;

class NotifyCaterer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notify-caterer';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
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
    }
}
