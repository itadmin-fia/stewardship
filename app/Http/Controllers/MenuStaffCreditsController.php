<?php

namespace App\Http\Controllers;

use App\Jobs\SendMenuNotificationToFamilies;
use App\Models\Menu;
use App\Models\CateringCompany;
use App\Models\MenuItem;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class MenuStaffCreditsController extends Controller
{
    public function __invoke(Menu $menu)
    {        
        $menu->loadCount(['selectedMenuItems' => fn($q) => $q->whereDate('date', '>', now())]);
        
        $staff = Staff::whereDoesntHave('cateringCredits', fn($q) => $q->where('menu_id', $menu->id))->with('category')->get();

        foreach ($staff as $s) {
            $s->cateringCredits()->create([
                'menu_id' => $menu->id,
                'credits' => min((($s->category->options['catering_credit'] ?? 0) * $menu->selected_menu_items_count),  ($s->category->options['maximum_credit'] ?? 0)) * 100
            ]);
        }

        request()->session()->flash('success', "Credits were allocated to eligible staff");

        return to_route('menu.index');
    }
    
}
