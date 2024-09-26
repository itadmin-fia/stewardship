<?php

namespace App\Http\Controllers;

use App\Models\CateringCompany;
use App\Models\MealType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class MealTypeController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(MealType::class, 'meal_type');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $meal_types = MealType::when($request->filled('name'), fn($q) => $q->where('name', 'LIKE', '%' . $request->name . '%'))
            ->select('id', 'name', 'code', 'price', 'cost')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('MealType/Index', [
            'meal_types' => $meal_types,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Form/Create', [
            'form_input_groups' => MealType::formInputGroups(),
            'record_type' => 'Meal Type',
            'submit_route' => route('meal_type.store'),
            'cancel_route' => route('meal_type.index'),
            'form_data' => [
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Meal Types',
                    'href' => route('meal_type.index')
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
            'code' => 'required',
            'price' => 'required',
            'cost' => 'required',
        ]);
        
        MealType::create([
            'name' => $request->name,
            'code' => $request->code,
            'price' => $request->price * 100,
            'cost' => $request->cost * 100,
        ]);
        
        return to_route('meal_type.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(MealType $meal_type)
    {
        return Inertia::render('MealType/Show', [
            'meal_type' => $meal_type,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MealType $meal_type)
    {
        $meal_type->price = $meal_type->price / 100;
        $meal_type->cost = $meal_type->cost / 100;
        
        return Inertia::render('Form/Edit', [
            'item' => $meal_type,
            'form_input_groups' => MealType::formInputGroups(),
            'record_type' => 'Meal Type',
            'submit_route' => route('meal_type.update', $meal_type->id),
            'cancel_route' => route('meal_type.index'),
            'form_data' => [
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Meal Types',
                    'href' => route('meal_type.index')
                ],
                [
                    'label' => $meal_type->name,
                    'href' => route('meal_type.show', $meal_type->id)
                ],
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MealType $meal_type)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required',
            'price' => 'required',
            'cost' => 'required',
        ]);
        
        $meal_type->update([
            'name' => $request->name,
            'code' => $request->code,
            'price' => $request->price * 100,
            'cost' => $request->cost * 100,
        ]);

        return to_route('meal_type.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, MealType $meal_type)
    {       
        $meal_type->delete();

        $request->session()->flash('success', "Meal Type was deleted");

        return to_route('meal_type.index');
    }
}
