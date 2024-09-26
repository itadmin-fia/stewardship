<?php

namespace App\Http\Controllers;

use App\Models\CateringCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class CateringCompanyController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(CateringCompany::class, 'catering_company');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $catering_companies = CateringCompany::when($request->filled('name'), fn($q) => $q->where('name', 'LIKE', '%' . $request->name . '%'))
            ->select('catering_companies.id', 'catering_companies.name', 'catering_companies.slug', )
            ->with('contact')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();
        
        return Inertia::render('CateringCompany/Index', [
            'catering_companies' => $catering_companies,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {       
        return Inertia::render('CateringCompany/Create', [
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'name' => 'required|string|max:255|unique:'.CateringCompany::class,
        ]);
        
        $catering_company = CateringCompany::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name, '-'),
        ]);

        $catering_company->addContact([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'mobile' => $request->mobile,
        ]);

        $request->session()->flash('success', "{$catering_company->name} was created");
        
        return to_route('catering_company.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(CateringCompany $catering_company)
    {
        return Inertia::render('CateringCompany/Show', [
            'catering_company' => $catering_company->load('caterers:id,first_name,last_name', 'contact')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CateringCompany $catering_company)
    {   
        return Inertia::render('CateringCompany/Edit', [
            'catering_company' => $catering_company->load('contact'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CateringCompany $catering_company)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('catering_companies')->ignore($catering_company->id),
            ],
        ]);
        
        $catering_company->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name, '-'),
        ]);

        $catering_company->updateContact([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'mobile' => $request->mobile,
        ]);

        $request->session()->flash('success', "{$catering_company->name}'s record was updated");

        return to_route('catering_company.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, CateringCompany $catering_company)
    {
        $name = $catering_company->name;
        
        $catering_company->contact->delete();

        $catering_company->delete();

        $request->session()->flash('success', "CateringCompany {$name} was deleted");
        
        return to_route('catering_company.index');
    }
}
