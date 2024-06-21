<?php

namespace App\Http\Controllers;

use App\Jobs\SendMenuNotificationToFamilies;
use App\Models\Menu;
use App\Models\CateringCompany;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class MenuFamilyNotificationController extends Controller
{
    public function __invoke(Menu $menu)
    {
        SendMenuNotificationToFamilies::dispatch($menu);

        $menu->update([
            'notified_families_at' => now()
        ]);

        return to_route('menu.index');
    }
    
}
