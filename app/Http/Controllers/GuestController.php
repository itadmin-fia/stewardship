<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Family;
use App\Models\MealType;
use App\Models\MenuItem;
use App\Models\Notification;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class GuestController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Guest::class, 'guest');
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
        
        $guests = Guest::when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
            ->select('guests.id', 'guests.first_name', 'guests.last_name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();
        
        return Inertia::render('Guest/Index', [
            'guests' => $guests,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {       
        return Inertia::render('Form/Create', [
            'form_input_groups' => Guest::formInputGroups(),
            'record_type' => 'Guest',
            'submit_route' => route('guest.store'),
            'cancel_route' => route('guest.index'),
            'form_data' => [
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Guests',
                    'href' => route('guest.index')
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
            'first_name' => 'required',
            'last_name' => 'required',
        ]);
        
        $guest = Guest::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
        ]);

        session()->flash('success', "{$guest->first_name} was created");
        
        return to_route('guest.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guest $guest)
    {
        return Inertia::render('Guest/Show', [
            'guest' => $guest
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guest $guest)
    {   
        return Inertia::render('Form/Edit', [
            'item' => $guest,
            'form_input_groups' => Guest::formInputGroups(),
            'record_type' => 'Guest',
            'submit_route' => route('guest.update', $guest->id),
            'cancel_route' => route('guest.index'),
            'form_data' => [
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Guests',
                    'href' => route('guest.index')
                ],
                [
                    'label' => $guest->name,
                    'href' => route('guest.show', $guest->id)
                ],
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guest $guest)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
        ]);
        
        $guest->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
        ]);

        session()->flash('success', "{$guest->first_name}'s record was updated");

        return to_route('guest.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Guest $guest)
    {
        $first_name = $guest->first_name;
        
        $guest->delete();

        session()->flash('success', "Guest {$first_name} was deleted");
        
        return to_route('guest.index');
    }
}
