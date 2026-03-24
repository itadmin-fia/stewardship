<?php

namespace App\Http\Controllers;

use App\Models\MealOrder;
use App\Models\MealType;
use App\Models\Menu;
use App\Models\SelectedMenuItem;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Relations\MorphTo;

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
            ->with('mealOrders.mealType')
            ->with(['mealOrders.orderable' => function (MorphTo $morphTo) {
                $morphTo->morphWith([
                    Student::class => ['category'],
                    Staff::class => ['category'],
                ]);
            }])
            ->first();

        if($selectedMenuItem?->mealOrders != null)
        {
            foreach($selectedMenuItem->mealOrders as $order)
            {
                if($order->orderable->category?->name != null && str_contains($order->orderable->category?->name, 'Staff'))
                    $order->orderable->category->name = 'Staff';
            }
        }
        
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
        
        return back();
    }

    public function destroy(Request $request, MealOrder $meal_order)
    {
        $meal_order->update([
            'supplied' => false
        ]);

        return back();
    }
}
