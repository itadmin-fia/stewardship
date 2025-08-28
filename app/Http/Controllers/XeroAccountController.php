<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\XeroAccount;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class XeroAccountController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Category::class, 'xero_accounts');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $accounts = XeroAccount::when($request->filled('name'), fn($q) => $q->where('name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('code'), fn($q) => $q->where('code', 'LIKE', '%' . $request->code . '%'))
            ->when($request->filled('type'), fn($q) => $q->where('type', $request->type))
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('XeroAccount/Index', [
            'accounts' => $accounts,
            'types' => XeroAccount::TYPES,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('XeroAccount/Create', [
            'types' => XeroAccount::TYPES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'name' => 'required|string|max:255|unique:'.Category::class,
            'type' => 'required',
            'code' => 'required|string|max:255|unique:'.Category::class,
            'tax_code' => 'required',
        ]);
        
        Category::create([
            'name' => $request->name,
            'type' => $request->type,
            'code' => $request->code,
            'tax_code' => $request->tax_code,
            'options' => $request->options,
        ]);
        
        return to_route('xero_accounts.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(XeroAccount $account)
    {
        return Inertia::render('XeroAccount/Show', [
            'xero_account' => $account,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(XeroAccount $account)
    {
        return Inertia::render('XeroAccount/Edit', [
            'account' => $account,
            'types' => Category::TYPES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $account)
    {
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('xero_accounts')->ignore($account->id),
            ],
            'type' => 'required',
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('xero_accounts')->ignore($account->id),
            ],
        ]);
        
        $account->update([
            'name' => $request->name,
            'type' => $request->type,
            'code' => $request->code,
            'tax_code'=> $request->tax_code,
            'options' => $request->options,
        ]);

        return to_route('xero_accounts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, XeroAccount $account)
    {
        $name = $account->name;
        
        $account->delete();

        session()->flash('success', "Xero Account {$name} was deleted");

        return to_route('xero_accounts.index');
    }
}
