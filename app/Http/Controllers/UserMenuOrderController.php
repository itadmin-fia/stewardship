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
use DateTime;

class UserMenuOrderController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'menus.starts_at');
        $sort_direction = $request->input('sort_direction', 'desc');

        $user = Auth::User();
        $view_all = $user->admin ? true : $user->role->permissions['menu'] ?? 0 > 3;
        $date = new DateTime("1950-01-01 00:00:00");
        
        $menus = Menu::leftJoin('catering_companies', 'menus.catering_company_id', 'catering_companies.id')
            ->leftJoin('menu_orders', fn($join) => $join->on('menu_orders.menu_id', 'menus.id')->where('menu_orders.family_id', Auth::user()->family_id))
            ->when($request->filled('catering_company'), fn($q) => $q->where('catering_company_id', $request->catering_company))
            ->when($view_all === false, fn($q) => $q->where('menus.notified_families_at', '>=', $date))
            ->select(
                'menus.id', 
                'menu_orders.id as menu_order_id', 
                'menus.starts_at', 
                'menus.ends_at', 
                'menus.catering_company_id', 
                'catering_companies.name as catering_company_name', 
                'catering_companies.slug as catering_company_slug',
                'menu_orders.credits',
                'menu_orders.price',
                'menu_orders.cost',
                'menu_orders.meal_counts',
            )
            ->orderBy($sort, $sort_direction)
            ->orderBy('menus.id', 'asc')
            ->paginate(30)->withQueryString();
        
        return Inertia::render('UserMenuOrder/Index', [
            'menus' => $menus,
            'catering_companies' => fn() => CateringCompany::select('id', 'name', 'slug')->get(),
        ]);
    }

    public function create(Menu $menu)
    {       
        if($menuOrder = MenuOrder::where('menu_id', $menu->id)->where('family_id', Auth::user()->family_id)->first())
        {
            return to_route('user_menu_order.edit', [$menu, $menuOrder]);
        }
        
        $students = null;
        $staff = null;

        $user = Auth::user()->load('staff', 'guardian', 'student');

        if($user->guardian)
        {
            $students = $user->guardian->family?->students  ?? [];
            $staff = $user->guardian->family?->staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]) ?? [];
        } 
        elseif($user->student)
        {
            $students = $user->student->family?->students  ?? [];
            $staff = $user->student->family?->staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]) ?? [];
        }
        elseif($user->staff)
        {
            $students = $user->staff->family?->students ?? [];
            $staff = $user->staff->family?->staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]) ?? [];
        }
        
        return Inertia::render('UserMenuOrder/Create', [
            'menu' => $menu->load('cateringCompany:id,name,slug', 'selectedMenuItems:id,menu_id,menu_item_id,description,date', 'selectedMenuItems.menuItem:id,name,meat'),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'students' => $students,
            'staff' => $staff,
        ]);
    }

    public function store(Request $request, Menu $menu)
    {   
        if($menuOrder = MenuOrder::where('menu_id', $menu->id)->where('family_id', Auth::user()->family_id)->first())
        {
            session()->flash('error', "A Menu order has already been created for your family");
            
            return to_route('user_menu_order.edit', [$menu, $menuOrder]);
        }
        
        $request->validate([
        ]);

        $menuOrder = MenuOrder::create([
            'menu_id' => $menu->id,
            'family_id' => Auth::user()->family_id,
            'credits' => $request->credits,
            'cost' => $request->cost,
            'price' => $request->price,
            'meal_counts' => $request->meal_counts,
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

        session()->flash('success', "Your Menu order was created");
        
        return to_route('user_menu_order.index');
    }

    public function show(Menu $menu, MenuOrder $menuOrder)
    {
        $students = null;
        $staff = null;

        $user = Auth::user()->load('staff', 'guardian', 'student');

        if($user->guardian)
        {
            $students = $user->guardian->family?->students ?? [];
            $staff = $user->guardian->family?->staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]) ?? [];
        } 
        elseif($user->student)
        {
            $students = $user->student->family?->students ?? [];
            $staff = $user->student->family?->staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]) ?? [];
        }
        elseif($user->staff)
        {
            $students = $user->staff->family?->students ?? [];
            $staff = $user->staff->family?->staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]) ?? [];
        }
        
        return Inertia::render('UserMenuOrder/Show', [
            'menu' => $menu->load('cateringCompany:id,name,slug', 'selectedMenuItems:id,menu_id,menu_item_id,description,date', 'selectedMenuItems.menuItem:id,name,meat'),
            'menu_order' => $menuOrder->load('mealOrders.mealType'),
            'students' => $students,
            'staff' => $staff,
        ]);
    }

    public function edit(Menu $menu, MenuOrder $menuOrder)
    {       
        // TODO: Authorise user by family
        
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
        
        return Inertia::render('UserMenuOrder/Edit', [
            'menu' => $menu->load('cateringCompany:id,name,slug', 'selectedMenuItems:id,menu_id,menu_item_id,description,date', 'selectedMenuItems.menuItem:id,name,meat'),
            'menu_order' => $menuOrder->load('mealOrders'),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'students' => $students,
            'staff' => $staff->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]),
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

        session()->flash('success', "Your Menu order was updated");
        
        return to_route('user_menu_order.index');
    }

    public function destroy(Request $request, MenuOrder $menuOrder)
    {
        $menuOrder->delete();

        return to_route('user_menu_order.index');
    }
}
