<?php

namespace App\Http\Controllers;

use App\Jobs\SendMenuNotificationToCaterer;
use App\Jobs\SendMenuNotificationToFamilies;
use App\Models\Menu;
use App\Models\CateringCompany;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class MenuCatererNotificationController extends Controller
{
    public function __invoke(Request $request, Menu $menu)
    {        
        $menu->load([
            'cateringCompany.contact',
            'selectedMenuItems' => fn($q) => $q->where('date', '>=', $request->starts_at)->where('date', '<=', $request->ends_at)->orderBy('date', 'asc')->with('mealOrders.orderable', 'mealOrders.mealType')
        ]);
        
        SendMenuNotificationToCaterer::dispatch($menu, $menu->selectedMenuItems, $request->starts_at, $request->ends_at);   

        request()->session()->flash('success', "Notification was sent");

        return to_route('menu.index');
    }
    
}
