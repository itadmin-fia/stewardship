<?php

namespace App\Http\Controllers;

use App\Models\MealOrder;
use App\Models\MealType;
use App\Models\Menu;
use App\Models\SelectedMenuItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class SelectedMenuItemFinalizeController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SelectedMenuItem $selected_menu_item)
    {
        $selected_menu_item->update([
            'finalized' => true
        ]);
        
        return to_route('today.meal_order.index');
    }

    public function destroy(Request $request, SelectedMenuItem $selected_menu_item)
    {
        $selected_menu_item->update([
            'finalized' => false
        ]);
        
        return to_route('today.meal_order.index');
    }
}
