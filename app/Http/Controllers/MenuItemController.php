<?php

namespace App\Http\Controllers;

use App\Models\CateringCompany;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class MenuItemController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(MenuItem::class, 'menu_item');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'menu_item_name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $menu_items = MenuItem::leftJoin('catering_companies', 'menu_items.catering_company_id', 'catering_companies.id')
            ->when($request->filled('name'), fn($q) => $q->where('menu_items.name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('catering_company'), fn($q) => $q->where('menu_items.catering_company_id', $request->catering_company))
            ->when($request->filled('meat'), fn($q) => $q->where('menu_items.meat', $request->meat))
            ->select('menu_items.id', 'menu_items.name as menu_item_name', 'menu_items.meat', 'menu_items.catering_company_id', 'catering_companies.name as catering_company_name', 'catering_companies.slug as catering_company_slug')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('MenuItem/Index', [
            'menu_items' => $menu_items,
            'meat_types' => fn() => MenuItem::MEAT_TYPES,
            'catering_companies' => fn() => CateringCompany::select('id', 'name', 'slug')->orderBy('name', 'asc')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Form/Create', [
            'form_input_groups' => MenuItem::formInputGroups(),
            'record_type' => 'Menu Item',
            'submit_route' => route('menu_item.store'),
            'cancel_route' => route('menu_item.index'),
            'form_data' => [
                'meat_types' => MenuItem::MEAT_TYPES,
                'catering_companies' => CateringCompany::select('id', 'name', 'slug')->orderBy('name', 'asc')->get()
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Menu Items',
                    'href' => route('menu_item.index')
                ]
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'meat' => 'required',
            'catering_company_id' => 'required',
        ]);
        
        MenuItem::create([
            'name' => $request->name,
            'description' => $request->description,
            'meat' => $request->meat,
            'catering_company_id' => $request->catering_company_id,
        ]);
        
        return to_route('menu_item.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(MenuItem $menu_item)
    {
        return Inertia::render('MenuItem/Show', [
            'menu_item' => $menu_item->load('cateringCompany:id,name,slug'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuItem $menu_item)
    {
        return Inertia::render('Form/Edit', [
            'item' => $menu_item,
            'form_input_groups' => MenuItem::formInputGroups(),
            'record_type' => 'Menu Item',
            'submit_route' => route('menu_item.update', $menu_item->id),
            'cancel_route' => route('menu_item.index'),
            'form_data' => [
                'meat_types' => MenuItem::MEAT_TYPES,
                'catering_companies' => CateringCompany::select('id', 'name', 'slug')->orderBy('name', 'asc')->get()
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Menu Items',
                    'href' => route('menu_item.index')
                ],
                [
                    'label' => $menu_item->name,
                    'href' => route('menu_item.show', $menu_item->id)
                ],
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MenuItem $menu_item)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'meat' => 'required',
            'catering_company_id' => 'required',
        ]);
        
        $menu_item->update([
            'name' => $request->name,
            'description' => $request->description,
            'meat' => $request->meat,
            'catering_company_id' => $request->catering_company_id,
        ]);

        return to_route('menu_item.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, MenuItem $menu_item)
    {
        $name = $menu_item->name;
        
        $menu_item->delete();

        $request->session()->flash('success', "MenuItem {$name} was deleted");

        return to_route('menu_item.index');
    }
}
