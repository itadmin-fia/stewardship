<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Family;
use App\Models\MealType;
use App\Models\MenuItem;
use App\Models\Notification;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Staff::class, 'staff');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'first_name');
        $sort_direction = $request->input('sort_direction', 'asc');
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);
        
        $staff = Staff::leftJoin('categories', 'staff.category_id', 'categories.id')
            ->when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('category'), fn($q) => $q->where('category_id', $request->category))
            ->select('staff.id', 'staff.first_name', 'staff.last_name', 'staff.category_id', 'categories.name as category_name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();
        
        return Inertia::render('Staff/Index', [
            'staff' => $staff,
            'categories' => fn() => Category::where('type', 'staff')->select('id', 'name', 'code')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {       
        return Inertia::render('Staff/Create', [
            'categories' => fn() => Category::where('type', 'staff')->select('id', 'name', 'code')->get(),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'notifications' => Notification::select('id', 'name')->orderBy('name', 'asc')->get(),
            'meat_types' => MenuItem::MEAT_TYPES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'category_id' => 'required',
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
            'family_id' => 'required_if_declined:new_family'
        ]);

        $family = $request->new_family 
            ? Family::create(['name' => $request->last_name])
            : Family::find($request->family_id);
        
        $staff = Staff::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'category_id' => $request->category_id,
            'meal_type_id' => $request->meal_type_id,
            'family_id' => $family->id,
            'disabled_meats' => $request->disabled_meats,
        ]);

        if($request->user)
        {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => User::generateHashedPassword(),
                'staff_id' => $staff->id,
                'family_id' => $staff->family_id,
            ]);

            $user->notifications()->sync($request->notifications);
        }

        session()->flash('success', "{$staff->first_name} was created");
        
        return to_route('staff.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Staff $staff)
    {
        return Inertia::render('Staff/Show', [
            'staff' => $staff->load('category:id,name,code')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Staff $staff)
    {   
        return Inertia::render('Staff/Edit', [
            'staff' => $staff->load('user'),
            'categories' => fn() => Category::where('type', 'staff')->select('id', 'name', 'code')->get(),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'notifications' => Notification::select('id', 'name')->orderBy('name', 'asc')->get(),
            'meat_types' => MenuItem::MEAT_TYPES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'category_id' => 'required',
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
        ]);
        
        $staff->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'category_id' => $request->category_id,
            'meal_type_id' => $request->meal_type_id,
            'disabled_meats' => $request->disabled_meats,
        ]);

        if(!$staff->family_id)
        {
            $family = $request->new_family 
                ? Family::create(['name' => $request->last_name])
                : Family::find($request->family_id);

            $staff->update(['family_id' => $family->id]);
        }

        if($request->user)
        {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => User::generateHashedPassword(),
                'family_id' => $staff->family_id,
                'staff_id' => $staff->id,
            ]);

            $user->notifications()->sync($request->notifications);
        }

        

        session()->flash('success', "{$staff->first_name}'s record was updated");

        return to_route('staff.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Staff $staff)
    {
        $first_name = $staff->first_name;
        
        $staff->delete();

        session()->flash('success', "Staff {$first_name} was deleted");
        
        return to_route('staff.index');
    }
}
