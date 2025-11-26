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

class DailyMealOrderController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $date)
    {
        $startOfMonth = Carbon::parse($date)->startOfMonth()->startOfDay();
        $endOfMonth = Carbon::parse($date)->endOfMonth()->endOfDay();

        $selectedMenuItems = SelectedMenuItem::whereBetween('date', [$startOfMonth, $endOfMonth])->get();

        $selectedMenuItem = SelectedMenuItem::whereDate('date', $date)
            ->with('menu.cateringCompany')
            ->with('menuItem')
            ->with('mealOrders.orderable', 'mealOrders.mealType')
            ->first();        

        $selectedMenuItem->mealOrders = $selectedMenuItem->mealOrders->sortBy('orderable.first_name');
        
        return Inertia::render('DailyMealOrder/Index', [
            'selected_menu_item' => $selectedMenuItem,
            'selected_menu_items' => $selectedMenuItems
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Menu $menu)
    {       
        $students = null;
        $staff = null;

        $user = Auth::user()->load('staff', 'guardian', 'student');

        if(Auth::user()->guardian)
        {
            $students = $user->guardian->family->students;
            $staff = $user->guardian->family->staff;
        } 
        elseif(Auth::user()->student)
        {
            $students = $user->student->family->students;
            $staff = $user->student->family->staff;
        }
        elseif(Auth::user()->staff)
        {
            $students = $user->staff->family->students;
            $staff = $user->staff->family->staff;
        }
        
        return Inertia::render('MealOrder/Create', [
            'menu' => $menu->load('cateringCompany:id,name,slug', 'selectedMenuItems:id,menu_id,menu_item_id,description,date', 'selectedMenuItems.menuItem:id,name,meat'),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'students' => $students,
            'staff' => $staff,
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
        
        return to_route('daily.meal_order.index', [$request->date]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, MealOrder $meal_order)
    {
        $first_name = $meal_order->first_name;
        
        $meal_order->delete();

        session()->flash('success', "MealOrder {$first_name} was deleted");
        
        return to_route('meal_order.index');
    }
}
