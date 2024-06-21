<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Family;
use App\Models\Guardian;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class GuardianController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Guardian::class, 'guardian');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'first_name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $guardians = Guardian::when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
            ->select('guardians.id', 'guardians.first_name', 'guardians.last_name', 'guardians.relationship')
            ->orderBy($sort, $sort_direction)
            ->paginate(30);
        
        return Inertia::render('Guardian/Index', [
            'guardians' => $guardians,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {       
        return Inertia::render('Guardian/Create', [
            'notifications' => Notification::select('id', 'name')->orderBy('name', 'asc')->get(),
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
            'relationship' => 'required|string|max:255',
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
            'family_id' => 'required_if_declined:new_family'
        ]);

        $family = $request->new_family 
            ? Family::create(['name' => $request->last_name])
            : Family::find($request->family_id);
        
        $guardian = Guardian::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'relationship' => $request->relationship,
            'family_id' => $family->id,
        ]);

        if($request->user)
        {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => $this->generateHashedPassword(),
                'family_id' => $family->id,
                'guardian_id' => $guardian->id,
            ]);

            $user->notifications()->sync($request->notifications);
        }

        $request->session()->flash('success', "{$guardian->first_name} was created");
        
        return to_route('guardian.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guardian $guardian)
    {
        return Inertia::render('Guardian/Show', [
            'guardian' => $guardian->load('family:id,name', 'family.guardians:id,first_name,last_name,family_id', 'family.students:id,first_name,last_name,family_id')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guardian $guardian)
    {   
        return Inertia::render('Guardian/Edit', [
            'guardian' => $guardian->load('user'),
            'notifications' => Notification::select('id', 'name')->orderBy('name', 'asc')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guardian $guardian)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'relationship' => [
                'required',
                'string',
                'max:255'
            ],
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
        ]);
        
        $guardian->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'relationship' => $request->relationship,
        ]);

        if($request->user)
        {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => $this->generateHashedPassword(),
                'family_id' => $guardian->family_id,
                'guardian_id' => $guardian->id,
            ]);

            $user->notifications()->sync($request->notifications);
        }

        $request->session()->flash('success', "{$guardian->first_name}'s record was updated");

        return to_route('guardian.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Guardian $guardian)
    {
        $first_name = $guardian->first_name;
        
        $guardian->delete();

        $request->session()->flash('success', "Guardian {$first_name} was deleted");
        
        return to_route('guardian.index');
    }

    protected function generateHashedPassword()
    {
        $random = str_shuffle('abcdefghjklmnopqrstuvwxyzABCDEFGHJKLMNOPQRSTUVWXYZ234567890!$%^&!$%^&');
        $password = substr($random, 0, 10);

        return Hash::make($password);
    }
}
