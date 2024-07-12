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

class TodaysMealOrderController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $selectedMenuItem = SelectedMenuItem::whereDate('date', now())
            ->with('menu.cateringCompany')
            ->with('menuItem')
            ->with('mealOrders.orderable.category', 'mealOrders.mealType')
            ->first();
        
        return Inertia::render('TodaysMealOrder/Index', [
            'selected_menu_item' => $selectedMenuItem,
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MealOrder $meal_order)
    {
        $meal_order->update([
            'supplied' => true
        ]);
        
        return to_route('today.meal_order.index');
    }

    public function destroy(Request $request, MealOrder $meal_order)
    {
        $meal_order->update([
            'supplied' => false
        ]);
        
        return to_route('today.meal_order.index');
    }
}
