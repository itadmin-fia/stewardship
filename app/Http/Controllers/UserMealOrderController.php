<?php

namespace App\Http\Controllers;

use App\Models\MealOrder;
use App\Models\MealType;
use App\Models\Menu;
use App\Models\SelectedMenuItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class UserMealOrderController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $date)
    {
        $startOfMonth = Carbon::parse($date)->startOfMonth()->startOfDay();
        $endOfMonth = Carbon::parse($date)->endOfMonth()->endOfDay();

        $selectedMenuItems = SelectedMenuItem::whereBetween('date', [$startOfMonth, $endOfMonth])
            ->withCount([
                'mealOrders' => fn($q) => $q->where('family_id', Auth::user()->family_id),
            ])
            ->get();
        
        $selectedMenuItem = SelectedMenuItem::whereDate('date', $date)
            ->with('menu.cateringCompany')
            ->with('menuItem')
            ->with([
                'mealOrders' => fn($q) => $q->where('family_id', Auth::user()->family_id)->with('orderable', 'mealType'),
            ])
            ->first();

        return Inertia::render('UserMealOrder/Index', [
            'selected_menu_item' => $selectedMenuItem,
            'selected_menu_items' => $selectedMenuItems,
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
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Menu $menu)
    {   
        $request->validate([
        ]);
        
        foreach ($request->meal_orders as $meal_order) 
        {
            MealOrder::create([
                'selected_menu_item_id' => $meal_order['selected_menu_item_id'],
                'family_id' => Auth::user()->family_id,
                'meal_type_id' => $meal_order['meal_type_id'],
                'orderable_id' => $meal_order['orderable_id'],
                'orderable_type' => "App\\Models\\" . $meal_order['orderable_type'],
            ]);
        }

        $request->session()->flash('success', "Your Meal order was created");
        
        return to_route('meal.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(MealOrder $meal_order)
    {
        return Inertia::render('MealOrder/Show', [
            'meal_order' => $meal_order->load('category:id,name,code', 'family:id,name', 'family.meal_orders:id,first_name,family_id', 'family.guardians:id,first_name,family_id')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MealOrder $meal_order)
    {   
        return Inertia::render('MealOrder/Edit', [
            'meal_order' => $meal_order,
            'categories' => fn() => Category::where('type', 'meal_order')->select('id', 'name', 'code')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MealOrder $meal_order)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'category_id' => 'required',
            'meal_order_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('meal_orders')->ignore($meal_order->id),
            ],
        ]);
        
        $meal_order->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'meal_order_number' => $request->meal_order_number,
            'category_id' => $request->category_id,
        ]);

        $request->session()->flash('success', "{$meal_order->first_name}'s record was updated");

        return to_route('meal_order.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, MealOrder $meal_order)
    {
        $first_name = $meal_order->first_name;
        
        $meal_order->delete();

        $request->session()->flash('success', "MealOrder {$first_name} was deleted");
        
        return to_route('meal_order.index');
    }
}
