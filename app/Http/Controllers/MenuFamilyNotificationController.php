<?php

namespace App\Http\Controllers;

use App\Jobs\SendMenuNotificationToFamilies;
use App\Models\Menu;
use App\Models\CateringCompany;
use App\Models\MenuItem;
use App\Models\User;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class MenuFamilyNotificationController extends Controller
{
    public function __invoke(Menu $menu)
    {        
        $isProd = app()->environment('production');
        if($isProd)
        {
            SendMenuNotificationToFamilies::dispatch($menu);   
            request()->session()->flash('success', "Notification was sent");
        }
        else
        {
            request()->session()->flash('success', "Email skipped in DEV Environment");
        }
        
        $menu->notified_families_at = new DateTime();
        $menu->save();

        return to_route('menu.index');
    }
    
}
