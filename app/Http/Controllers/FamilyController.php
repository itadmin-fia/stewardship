<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Family;
use App\Models\MealType;
use App\Models\MenuItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class FamilyController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Family::class, 'family');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'name');
        $sort_direction = $request->input('sort_direction', 'asc');
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);
        
        $families = Family::when($request->filled('name'), fn($q) => $q->where('name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('code'), fn($q) => $q->where('code', 'LIKE', '%' . $request->code . '%'))
            ->with('students:id,first_name,last_name,student_number,family_id','staff:id,first_name,last_name,family_id', 'guardians:id,first_name,last_name,family_id')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('Family/Index', [
            'families' => $families,
            'categories' => fn() => Category::select('id', 'type', 'name', 'code')->get(),
            'meal_types' => fn() => MealType::select('id', 'name', 'code', 'price')->get(),
            'notifications' => fn() => Notification::select('id', 'name')->orderBy('name', 'asc')->get(),
            'meat_types' => MenuItem::MEAT_TYPES,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $page = session('currentPage');
        return Inertia::render('Family/Create', [
            'currentPage' => $page,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $family = Family::create([
            'name' => $request->name,
            'code' => $request->code,
        ]);
        
        return to_route('family.show', $family->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Family $family)
    {
        $page = session('currentPage');
        return Inertia::render('Family/Show', [
            'family' => $family->load('students:id,first_name,last_name,student_number,category_id,family_id', 'students.category:id,name,code', 'staff:id,first_name,last_name,category_id,family_id', 'staff.category:id,name,code', 'guardians:id,first_name,last_name,relationship,family_id'),
            'categories' => fn() => Category::select('id', 'type', 'name', 'code')->get(),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'notifications' => Notification::select('id', 'name')->orderBy('name', 'asc')->get(),
            'meat_types' => MenuItem::MEAT_TYPES,
            'currentPage' => $page,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Family $family)
    {
        $page = session('currentPage');
        return Inertia::render('Family/Edit', [
            'family' => $family,
            'currentPage' => $page
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Family $family)
    {
        $page = session('currentPage');
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
        ]);
        
        $family->update([
            'name' => $request->name,
            'code' => $request->code,
        ]);

        return to_route('family.index', ['page' => $page]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Family $family)
    {
        $page = session('currentPage');
        $name = $family->name;

        $family->users->each(fn($user) => $user->update(['family_id' => null]));
        $family->staff->each(fn($s) => $s->update(['family_id' => null]));
        $family->students->each(fn($student) => $student->update(['family_id' => null]));
        $family->guardians->each(fn($guardian) => $guardian->update(['family_id' => null]));
        
        $family->delete();

        session()->flash('success', "Family {$name} was deleted");

        return to_route('family.index', ['page' => $page]);
    }
}
