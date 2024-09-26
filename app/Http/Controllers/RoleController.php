<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Role::class, 'role');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $roles = Role::when($request->filled('name'), fn($q) => $q->where('name', 'LIKE', '%' . $request->name . '%'))
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('Role/Index', [
            'roles' => $roles
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // dd(Role::PERMISSIONS);
        return Inertia::render('Role/Create', [
            'permissions' => Role::PERMISSIONS
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'name' => 'required',
        ]);
        
        Role::create([
            'name' => $request->name,
            'permissions' => $request->permissions,
        ]);
        
        return to_route('role.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        return Inertia::render('Role/Show', [
            'role' => $role->load('users:role_id,id,first_name,last_name'),
            'permissions' => Role::PERMISSIONS
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        return Inertia::render('Role/Edit', [
            'role' => $role,
            'permissions' => Role::PERMISSIONS,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required',
        ]);
        
        $role->update([
            'name' => $request->name,
            'permissions' => $request->permissions,
        ]);

        return to_route('role.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Role $role)
    {
        $name = $role->name;
        
        $role->delete();

        $request->session()->flash('success', "Role {$name} was deleted");

        return to_route('role.index');
    }
}
