<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Family;
use App\Models\Guardian;
use App\Models\MealType;
use App\Models\MenuItem;
use App\Models\Notification;
use App\Models\Role;
use App\Models\Skill;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Config;
use Debugbar;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        session()->flash('previous_route', $request->route()->action['as']);
        session()->flash('previous_route_params', $request->query());
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);
        
        $sort = $request->input('sort', 'first_name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $users = User::leftJoin('roles', 'users.role_id', 'roles.id')
            ->leftJoin('families', 'users.family_id', 'families.id')
            ->when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('email'), fn($q) => $q->where('email', 'LIKE', '%' . $request->email . '%'))
            ->when($request->filled('family'), fn($q) => $q->where('families.name', 'LIKE', '%' . $request->family . '%'))
            ->when($request->filled('role'), fn($q) => $q->where('role_id', $request->role))
            ->when($request->filled('person'), fn($q) => $q->whereNotNull($request->person . '_id'))
            ->when($request->filled('notification'), fn($q) => $q->whereHas('notifications', fn($q) => $q->where('id', $request->notification)))
            ->with('notifications')
            ->select(
                'users.id', 
                'users.first_name', 
                'users.last_name', 
                'users.email', 
                'users.role_id', 
                'users.staff_id',
                'users.guardian_id',
                'users.student_id',
                'users.caterer_id',
                'roles.name as role_name',
                'families.name as family_name',
                'users.family_id'
            )
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();
        
        return Inertia::render('User/Index', [
            'users' => $users,
            'roles' => fn() => Role::select('id', 'name')->get(),
            'notifications' => fn() => Notification::select('id', 'name', 'staff')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $notifications = Notification::select('id', 'name')->orderBy('name', 'asc')->get();
        $roles = Role::select('id', 'name')->orderBy('name', 'asc')->get();
        $page = session('currentPage');

        return Inertia::render('User/Create', [
            'notifications' => $notifications,
            'roles' => $roles,
            'categories' => fn() => Category::select('id', 'type', 'name', 'code')->get(),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'meat_types' => MenuItem::MEAT_TYPES,
            'currentPage' => $page,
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
            'email' => 'required|string|email|max:255|unique:'.User::class,
            'guardian_relationship' => 'required_if_accepted:guardian',
            'student_number' => ['nullable','string','max:255','unique:'.Student::class],
            'student_category_id' => 'required_if_accepted:student',
            'staff_category_id' => 'required_if_accepted:staff',
            'password' => ['nullable', 'string', Password::default()]
        ]);

        $family = $request->new_family 
            ? Family::create(['name' => $request->last_name])
            : Family::find($request->family_id);

        $staff = $request->staff ? Staff::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'category_id' => $request->staff_category_id,
            'family_id' => $family?->id,
            'meal_type_id' => $request->meal_type_id,
            'disabled_meats' => $request->disabled_meats,
        ]) : null;

        $student = $request->student ? Student::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'student_number' => $request->student_number,
            'category_id' => $request->student_category_id,
            'family_id' => $family?->id,
            'meal_type_id' => $request->meal_type_id,
            'disabled_meats' => $request->disabled_meats,
        ]) : null;

        $guardian = $request->guardian ? Guardian::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'relationship' => $request->guardian_relationship,
            'family_id' => $family?->id,
        ]) : null;

        
        
        $user = User::create([
            'email' => $request->email,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'role_id' => $request->role_id,
            'password' => User::generateHashedPassword($request->password),
            'family_id' => $family?->id,
            'staff_id' => $staff?->id,
            'student_id' => $student?->id,
            'guardian_id' => $guardian?->id,
        ]);

        $user->notifications()->attach($request->notifications);

        session()->flash('success', "{$user->first_name} was created");
        
        return to_route('user.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $page = session('currentPage');

        return Inertia::render('User/Show', [
            'user' => $user->load('role:id,name', 'notifications', 'family:id,name', 'family.guardians:id,first_name,last_name,family_id', 'family.students:id,first_name,last_name,family_id'),
            'currentPage' => $page,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $page = session('currentPage');

        request()->session()->reflash();
        
        $notifications = Notification::select('id', 'name')->orderBy('name', 'asc')->get();
        
        return Inertia::render('User/Edit', [
            'user' => $user->load('notifications', 'family:id,name'),
            'roles' => fn() => Role::select('id', 'name')->orderBy('name', 'asc')->get(),
            'notifications' => $notifications,
            'categories' => fn() => Category::select('id', 'type', 'name', 'code')->get(),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'meat_types' => MenuItem::MEAT_TYPES,
            'currentPage' => $page,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $page = session('currentPage');
    
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            'guardian_relationship' => 'required_if_accepted:guardian',
            'student_number' => ['nullable','string','max:255','unique:'.Student::class],
            'student_category_id' => 'required_if_accepted:student',
            'staff_category_id' => 'required_if_accepted:staff'
            ],
        ]);

        $family = null;
        $staff = null;
        $student = null;
        $guardian = null;

        if(!$family = $user->family)
        {
            $family = Family::find($request->family_id) ?? Family::create(['name' => $request->last_name]);
        }

        if($staff = $user->staff)
        {
            $staff?->update(['family_id' => $family?->id]);
        }
        else
        {
            $staff = $request->staff 
                ? Staff::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'category_id' => $request->staff_category_id,
                'family_id' => $family?->id,
                'meal_type_id' => $request->meal_type_id,
                'disabled_meats' => $request->disabled_meats,
            ]) : null;
        }

        if($student = $user->student)
        {
            $student?->update(['family_id' => $family?->id]);
        }
        else
        {
            $student = $request->student ? Student::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'student_number' => $request->student_number,
                'category_id' => $request->student_category_id,
                'family_id' => $family?->id,
                'meal_type_id' => $request->meal_type_id,
                'disabled_meats' => $request->disabled_meats,
            ]) : null;
        }

        if($guardian = $user->guardian)
        {
            $guardian?->update(['family_id' => $family?->id]);
        }
        else
        {
            $guardian = $request->guardian ? Guardian::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'relationship' => $request->guardian_relationship,
                'family_id' => $family?->id,
            ]) : null;
        }
        
        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'family_id' => $family?->id,
            'staff_id' => $staff?->id,
            'student_id' => $student?->id,
            'guardian_id' => $guardian?->id,
        ]);

        $user->notifications()->sync($request->notifications);

        session()->flash('success', "{$user->first_name}'s record was updated");

        $previous_route = $request->session()->pull('previous_route');
        $params = $request->session()->pull('previous_route_params');
       
        return $previous_route
        ? to_route($previous_route, $params)
        : to_route('user.index', ['page' => $page]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user)
    {
        $page = session('currentPage');

        $first_name = $user->first_name;
        
        $user->delete();

        session()->flash('success', "User {$first_name} was deleted");
        
        return to_route('user.index', ['page' => $page]);
    }
}
