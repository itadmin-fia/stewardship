<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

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
        $sort = $request->input('sort', 'first_name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $users = User::leftJoin('roles', 'users.role_id', 'roles.id')
            ->when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('email'), fn($q) => $q->where('email', 'LIKE', '%' . $request->email . '%'))
            ->when($request->filled('role'), fn($q) => $q->where('role_id', $request->role))
            ->with('notifications')
            ->select('users.id', 'users.first_name', 'users.last_name', 'users.email', 'users.role_id', 'roles.name as role_name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30);
        
        return Inertia::render('User/Index', [
            'users' => $users,
            'roles' => fn() => Role::select('id', 'name')->get(),
            'notifications' => fn() => Notification::select('id', 'name', 'staff', 'publication', 'project')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $notifications = Notification::select('id', 'name')->orderBy('name', 'asc')->get();
        $roles = Role::select('id', 'name')->orderBy('name', 'asc')->get();

        return Inertia::render('User/Create', [
            'notifications' => $notifications,
            'roles' => $roles,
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
        ]);
        
        $user = User::create([
            'email' => $request->email,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'role_id' => $request->role_id,
            'password' => $this->generateHashedPassword(),
        ]);

        $user->notifications()->attach($request->notifications);

        $request->session()->flash('success', "{$user->first_name} was created");
        
        return to_route('user.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return Inertia::render('User/Show', [
            'user' => $user->load('role:id,name', 'notifications', 'family:id,name', 'family.guardians:id,first_name,family_id', 'family.students:id,first_name,family_id')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $notifications = Notification::select('id', 'name')->orderBy('name', 'asc')->get();
        $roles = Role::select('id', 'name')->orderBy('name', 'asc')->get();
        
        return Inertia::render('User/Edit', [
            'user' => $user->load('notifications'),
            'roles' => fn() => Role::select('id', 'name')->get(),
            'notifications' => $notifications,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);
        
        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ]);

        $user->notifications()->sync($request->notifications);

        $request->session()->flash('success', "{$user->first_name}'s record was updated");

        return to_route('user.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user)
    {
        $first_name = $user->first_name;
        
        $user->delete();

        $request->session()->flash('success', "User {$first_name} was deleted");
        
        return to_route('user.index');
    }

    protected function generateHashedPassword()
    {
        $random = str_shuffle('abcdefghjklmnopqrstuvwxyzABCDEFGHJKLMNOPQRSTUVWXYZ234567890!$%^&!$%^&');
        $password = substr($random, 0, 10);

        return Hash::make($password);
    }
}
