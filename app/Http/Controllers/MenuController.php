<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\CateringCompany;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use DateTime;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Menu::class, 'menu');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'starts_at');
        $sort_direction = $request->input('sort_direction', 'desc');

        $user = Auth::User();
        $view_all = $user->admin ? true : $user->role->permissions['menu'] ?? 0 > 3;
        $date = new DateTime("1950-01-01 00:00:00");
        
        $menus = Menu::leftJoin('catering_companies', 'menus.catering_company_id', 'catering_companies.id')
            ->when($request->filled('catering_company'), fn($q) => $q->where('catering_company_id', $request->catering_company))
            ->when($view_all === false, fn($q) => $q->where('menus.notified_families_at', '>=', $date))
            ->select('menus.id', 'menus.starts_at', 'menus.ends_at', 'menus.notified_families_at', 'menus.catering_company_id', 'catering_companies.name as catering_company_name', 'catering_companies.slug as catering_company_slug')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();
        
        return Inertia::render('Menu/Index', [
            'menus' => $menus,
            'catering_companies' => fn() => CateringCompany::select('id', 'name', 'slug')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {       
        return Inertia::render('Menu/Create', [
            'catering_companies' => fn() => CateringCompany::select('id', 'name', 'slug')->get(),
            'menu_items' => fn() => MenuItem::select('id', 'name', 'meat', 'description', 'catering_company_id')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'starts_at' => 'required|date',
            'ends_at' => 'required|date',
            'catering_company_id' => 'required',
        ]);

        $menu = Menu::create([
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'catering_company_id' => $request->catering_company_id,
            'disable_weekends' => $request->disable_weekends,
            'restrict_order_changes' => $request->restrict_order_changes,
        ]);

        $menu->selectMenuItems($request->menu_items);
        
        session()->flash('success', "Menu was created");
        
        return to_route('menu.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        return Inertia::render('Menu/Show', [
            'menu' => $menu->load('cateringCompany:id,name,slug', 'selectedMenuItems:id,menu_id,menu_item_id,description,date', 'selectedMenuItems.menuItem:id,name,description,meat')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {   
        return Inertia::render('Menu/Edit', [
            'menu' => $menu->load('selectedMenuItems:id,menu_id,menu_item_id,description,date'),
            'catering_companies' => fn() => CateringCompany::select('id', 'name', 'slug')->get(),
            'menu_items' => fn() => MenuItem::select('id', 'name', 'description', 'catering_company_id')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'starts_at' => 'required|date',
            'ends_at' => 'required|date',
            'catering_company_id' => 'required',
        ]);
        
        $menu->update([
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'catering_company_id' => $request->catering_company_id,
            'disable_weekends' => $request->disable_weekends,
            'restrict_order_changes' => $request->restrict_order_changes,
        ]);

        $menu->updateSelectedMenuItems($request->menu_items);

        session()->flash('success', "Menu was updated");

        return to_route('menu.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Menu $menu)
    {   
        $menu->delete();

        session()->flash('success', "Menu was deleted");
        
        return to_route('menu.index');
    }
}
