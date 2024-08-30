<?php

namespace App\Http\Controllers;

use App\Models\CateringCompany;
use App\Models\MealOrder;
use App\Models\MealType;
use App\Models\Menu;
use App\Models\MenuOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MenuOrderController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'menus.starts_at');
        $sort_direction = $request->input('sort_direction', 'desc');
        
        // $menus = Menu::leftJoin('catering_companies', 'menus.catering_company_id', 'catering_companies.id')
        //     ->join('menu_orders', fn($join) => $join->on('menu_orders.menu_id', 'menus.id'))
        //     ->leftJoin('families', fn($join) => $join->on('menu_orders.family_id', 'families.id'))
        //     ->leftJoin('guests', fn($join) => $join->on('menu_orders.guest_id', 'guests.id'))
        //     ->when($request->filled('family_name'), fn($q) => $q->where('families.name', 'LIKE', '%' . $request->family_name . '%'))
        //     ->when($request->filled('guest'), fn($q) => $q->where(fn($q) => $q->where('first_name', 'LIKE', '%' . $request->guest . '%')->orWhere('last_name', 'LIKE', '%' . $request->guest . '%')))
        //     ->when($request->filled('catering_company'), fn($q) => $q->where('catering_company_id', $request->catering_company))
        //     ->select(
        //         'menus.id', 
        //         'menu_orders.id as menu_order_id', 
        //         'menus.starts_at', 
        //         'menus.ends_at', 
        //         'menus.catering_company_id', 
        //         'catering_companies.name as catering_company_name', 
        //         'catering_companies.slug as catering_company_slug', 
        //         'families.name as family_name',
        //         'families.code as family_code', 
        //         'menu_orders.family_id',
        //         'menu_orders.credits',
        //         'menu_orders.price',
        //         'menu_orders.cost',
        //         'menu_orders.meal_counts',
        //         'menu_orders.guest_id',
        //         'guests.first_name',
        //         'guests.last_name',
        //     )
        //     ->orderBy($sort, $sort_direction)
        //     ->paginate(30);

        $menus = MenuOrder::join('menus', 'menu_orders.menu_id', 'menus.id')
            ->leftJoin('catering_companies', 'menus.catering_company_id', 'catering_companies.id')
            ->leftJoin('families','menu_orders.family_id', 'families.id')
            ->leftJoin('guests','menu_orders.guest_id', 'guests.id')
            ->when($request->filled('family_name'), fn($q) => $q->where('families.name', 'LIKE', '%' . $request->family_name . '%'))
            ->when($request->filled('guest'), fn($q) => $q->where(fn($q) => $q->where('guests.first_name', 'LIKE', '%' . $request->guest . '%')->orWhere('guests.last_name', 'LIKE', '%' . $request->guest . '%')))
            ->when($request->filled('catering_company'), fn($q) => $q->where('menus.catering_company_id', $request->catering_company))
            ->select(
                'menus.id', 
                'menu_orders.id as menu_order_id',
                'menu_orders.menu_id', 
                'menus.starts_at', 
                'menus.ends_at', 
                'menus.catering_company_id', 
                'catering_companies.name as catering_company_name', 
                'catering_companies.slug as catering_company_slug', 
                'families.name as family_name',
                'families.code as family_code', 
                'menu_orders.family_id',
                'menu_orders.credits',
                'menu_orders.price',
                'menu_orders.cost',
                'menu_orders.meal_counts',
                'menu_orders.guest_id',
                'guests.first_name',
                'guests.last_name',
            )
            ->orderBy($sort, $sort_direction)
            ->orderBy('family_name', 'asc')
            ->paginate(30)->withQueryString();
        
        return Inertia::render('MenuOrder/Index', [
            'menus' => $menus,
            'catering_companies' => fn() => CateringCompany::select('id', 'name', 'slug')->get(),
        ]);
    }

    public function create(Menu $menu)
    {               
        return Inertia::render('MenuOrder/Create', [
            'menu' => $menu->load('cateringCompany:id,name,slug', 'selectedMenuItems:id,menu_id,menu_item_id,description,date', 'selectedMenuItems.menuItem:id,name,meat'),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
        ]);
    }

    public function store(Request $request, Menu $menu)
    {   
        if($request->family_id && $menuOrder = MenuOrder::where('menu_id', $menu->id)->where('family_id', $request->family_id)->first())
        {
            $request->session()->flash('error', "A Menu order has already been created for your family");
            
            return to_route('user.menu_order.edit', [$menu, $menuOrder]);
        }
        else if($request->guest_id && $menuOrder = MenuOrder::where('menu_id', $menu->id)->where('guest_id', $request->guest_id)->first())
        {
            $request->session()->flash('error', "A Menu order has already been created for this guest");
            
            return to_route('user.menu_order.edit', [$menu, $menuOrder]);
        }
        
        $request->validate([
        ]);

        $menuOrder = MenuOrder::create([
            'menu_id' => $menu->id,
            'family_id' => $request->family ? $request->family_id : null,
            'guest_id' => $request->family ?  null : $request->guest_id,
            'credits' => $request->credits,
            'price' => $request->price,
            'cost' => $request->cost,
            'meal_counts' => $request->meal_counts,
        ]);
        
        foreach ($request->meal_orders as $meal_order) 
        {
            MealOrder::create([
                'selected_menu_item_id' => $meal_order['selected_menu_item_id'],
                'family_id' => $request->family ? $request->family_id : null,
                'guest_id' => $request->family ?  null : $request->guest_id,
                'meal_type_id' => $meal_order['meal_type_id'],
                'orderable_id' => $meal_order['orderable_id'],
                'orderable_type' => "App\\Models\\" . $meal_order['orderable_type'],
                'supplied' => false,
                'menu_order_id' => $menuOrder->id,
            ]);
        }

        $request->session()->flash('success', "Your Menu order was created");
        
        return to_route('menu_order.index');
    }

    public function show(Menu $menu, MenuOrder $menuOrder)
    {
        $menuOrder->load('family', 'family.students', 'family.staff', 'guest', 'mealOrders.mealType');
        
        $students = $menuOrder->family?->students;
        $staff = $menuOrder->family?->staff;
        $guest = $menuOrder->guest;
        
        return Inertia::render('MenuOrder/Show', [
            'menu' => $menu->load('cateringCompany:id,name,slug', 'selectedMenuItems:id,menu_id,menu_item_id,description,date', 'selectedMenuItems.menuItem:id,name,meat'),
            'menu_order' => $menuOrder,
            'students' => $students,
            'staff' => $staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]),
            'guest' => $guest,
        ]);
    }

    public function edit(Menu $menu, MenuOrder $menuOrder)
    {       
        // TODO: Authorise user by family
        $menuOrder->load('family', 'family.students', 'family.staff', 'guest', 'mealOrders');
        
        $students = $menuOrder->family?->students;
        $staff = $menuOrder->family?->staff;
        $guest = $menuOrder->guest;
        
        return Inertia::render('MenuOrder/Edit', [
            'menu' => $menu->load('cateringCompany:id,name,slug', 'selectedMenuItems:id,menu_id,menu_item_id,description,date', 'selectedMenuItems.menuItem:id,name,meat'),
            'menu_order' => $menuOrder,
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'students' => $students,
            'staff' => $staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]),
            'guest' => $guest,
        ]);
    }

    public function update(Request $request, Menu $menu, MenuOrder $menuOrder)
    {   
        $request->validate([
        ]);

        $menuOrder->update([
            'credits' => $request->credits,
            'price' => $request->price,
            'cost' => $request->cost,
            'meal_counts' => $request->meal_counts,
        ]);
        
        $menuOrder->updateSelectedMealOrders($request->meal_orders);

        $request->session()->flash('success', "Your Menu order was updated");
        
        return to_route('menu_order.index');
    }

    public function destroy(Request $request, MenuOrder $menuOrder)
    {
        $menuOrder->delete();

        return to_route('menu_order.index');
    }
}
