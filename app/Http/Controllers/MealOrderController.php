<?php

namespace App\Http\Controllers;

use App\Models\MealOrder;
use App\Models\MealType;
use App\Models\Menu;
use App\Models\MenuOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class MealOrderController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'id');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $meal_orders = MealOrder::leftJoin('categories', 'meal_orders.category_id', 'categories.id')
            ->when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('meal_order_number'), fn($q) => $q->where('meal_order_number', 'LIKE', '%' . $request->email . '%'))
            ->when($request->filled('category'), fn($q) => $q->where('category_id', $request->category))
            ->select('meal_orders.id', 'meal_orders.first_name', 'meal_orders.last_name', 'meal_orders.meal_order_number', 'meal_orders.category_id', 'categories.name as category_name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30);
        
        return Inertia::render('MealOrder/Index', [
            'meal_orders' => $meal_orders,
            'categories' => fn() => Category::where('type', 'meal_order')->select('id', 'name', 'code')->get(),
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

        $menuOrder = MenuOrder::create([
            'menu_id' => $menu->id,
            'family_id' => Auth::user()->family_id,
        ]);
        
        foreach ($request->meal_orders as $meal_order) 
        {
            MealOrder::create([
                'selected_menu_item_id' => $meal_order['selected_menu_item_id'],
                'family_id' => Auth::user()->family_id,
                'meal_type_id' => $meal_order['meal_type_id'],
                'orderable_id' => $meal_order['orderable_id'],
                'orderable_type' => "App\\Models\\" . $meal_order['orderable_type'],
                'supplied' => false,
                'menu_order_id' => $menuOrder->id,
            ]);
        }

        $request->session()->flash('success', "Your Meal order was created");
        
        return to_route('dashboard');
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
