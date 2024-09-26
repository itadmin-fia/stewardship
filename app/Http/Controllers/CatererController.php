<?php

namespace App\Http\Controllers;

use App\Models\Caterer;
use App\Models\CateringCompany;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class CatererController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Caterer::class, 'caterer');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'first_name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $caterers = Caterer::leftJoin('catering_companies', 'caterers.catering_company_id', 'catering_companies.id')
            ->when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('catering_company'), fn($q) => $q->where('catering_company_id', $request->catering_company))
            ->select('caterers.id', 'caterers.first_name', 'caterers.last_name', 'caterers.catering_company_id', 'catering_companies.name as catering_company_name', 'catering_companies.slug as catering_company_slug')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();
        
        return Inertia::render('Caterer/Index', [
            'caterers' => $caterers,
            'catering_companies' => fn() => CateringCompany::select('id', 'name', 'slug')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {       
        return Inertia::render('Caterer/Create', [
            'catering_companies' => fn() => CateringCompany::select('id', 'name', 'slug')->get(),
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
            'catering_company_id' => 'required',
        ]);
        
        $caterer = Caterer::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'catering_company_id' => $request->catering_company_id,
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => User::generateHashedPassword($request->password),
            'caterer_id' => $caterer->id,
        ]);

        $user->notifications()->sync($request->notifications);

        $request->session()->flash('success', "{$caterer->first_name} was created");
        
        return to_route('caterer.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Caterer $caterer)
    {
        return Inertia::render('Caterer/Show', [
            'caterer' => $caterer->load('cateringCompany:id,name,slug')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Caterer $caterer)
    {   
        return Inertia::render('Caterer/Edit', [
            'caterer' => $caterer,
            'catering_companies' => fn() => CateringCompany::select('id', 'name', 'slug')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Caterer $caterer)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'catering_company_id' => 'required',
        ]);
        
        $caterer->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'catering_company_id' => $request->catering_company_id,
        ]);

        $request->session()->flash('success', "{$caterer->first_name}'s record was updated");

        return to_route('caterer.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Caterer $caterer)
    {
        $first_name = $caterer->first_name;
        
        $caterer->delete();

        $request->session()->flash('success', "Caterer {$first_name} was deleted");
        
        return to_route('caterer.index');
    }
}
