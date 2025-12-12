<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\XeroAccount;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use App\Helpers\CacheHelper;
use Illuminate\Cache\Events\CacheHit;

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
        
        $accounts = XeroAccount::when($request->filled('name'), fn($q) => $q->where('xero_accounts.name', 'LIKE', '%' . $request->name . '%'))
            ->join('departments as department', 'xero_accounts.department_id', 'department.id')
            ->when($request->filled('code'), fn($q) => $q->where('xero_accounts.code', 'LIKE', '%' . $request->code . '%'))
            ->when($request->filled('department'), fn($q) => $q->where('xero_accounts.department_id', $request->department))
            ->when($request->filled('annual_budget'), fn($q) => $q->where('annual_budget', '>=', $request->annual_budget))
            ->when($request->filled('used_budget'), fn($q) => $q->where('used_budget', '>=', $request->used_budget))
            ->select('xero_accounts.*')
            ->with('department:id,name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('XeroAccount/Index', [
            'accounts' => $accounts,
            'departments' => CacheHelper::Cache('departments'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('XeroAccount/Create', [
            'departments' => CacheHelper::Cache('departments'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'code' => 'required|string|max:255|unique',
            'name' => 'required|string|max:255',
            'department_id' => 'required|int',
            'annual_budget' => 'required|numeric|min:1|max:9223372036854775807',
            'used_budget' => 'required|numeric|min:0|max:9223372036854775807',
        ]);
        
        XeroAccount::create([
            'code' => $request->code,
            'name' => $request->name,
            'department_id' => $request->department_id,
            'annual_budget' => $request->annual_budget,
            'used_budget' => $request->used_budget,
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
            'departments' => CacheHelper::Cache('departments'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, XeroAccount $account)
    {
        $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('xero_accounts')->ignore($account->id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('xero_accounts')->ignore($account->id),
            ],
            'department_id' => 'required|int',
            'annual_budget' => 'required|numeric|min:1|max:9223372036854775807',
            'used_budget' => 'required|numeric|min:0|max:9223372036854775807',
        ]);
        
        $account->update([
            'code' => $request->code,
            'name' => $request->name,
            'department_id' => $request->department_id,
            'annual_budget' => $request->annual_budget,
            'used_budget' => $request->used_budget,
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

    public function xero_auth_request(Request $request)
    {
        $xero_creds = CacheHelper::CacheObj('xeroCreds');

        if(!$xero_creds->is_valid())
            return Inertia::location($xero_creds->auth_url);

        return Inertia::render('XeroAccount/Authorize', [
            'xero_creds' => $xero_creds,
        ]);
    }

    public function xero_auth(Request $request)
    {
        $ret_code = $request['code'];
        $ret_scopes = $request['scope'];
        $ret_state = $request['state'];
        $xero_creds = CacheHelper::CacheObj('xeroCreds');

        if($ret_scopes == $xero_creds->scopes && $ret_state == $xero_creds->state)
        {
            $xero_creds->get_token($ret_code);
        }

        return to_route('xero_accounts.auth');
    }
}
