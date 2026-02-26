<?php

namespace App\Http\Controllers;

use App\Models\XeroAccount;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use App\Helpers\CacheHelper;
use App\Helpers\DBHelper;
use App\Models\PurchaseOrderDetail;
use Illuminate\Cache\Events\CacheHit;
use Illuminate\Support\Carbon;

class XeroAccountController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(XeroAccount::class, 'xero_account');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);
        $sort = $request->input('sort', 'name');
        $sort_direction = $request->input('sort_direction', 'asc');

        switch($sort)
        {
            case 'department': $sort = 'departments.name'; break;
            case 'status': $sort = 'status.name'; break;
            case 'priority': $sort = 'priority.name'; break;
        } 
        
        $accounts = XeroAccount::when($request->filled('name'), fn($q) => $q->where('xero_accounts.name', 'LIKE', '%' . $request->name . '%'))
            ->join('departments as department', 'xero_accounts.department_id', 'department.id')
            ->when($request->filled('code'), fn($q) => $q->where('xero_accounts.code', 'LIKE', '%' . $request->code . '%'))
            ->when($request->filled('department'), fn($q) => $q->where('xero_accounts.department_id', $request->department))
            ->when($request->filled('annual_budget'), fn($q) => $q->where('annual_budget', '>=', $request->annual_budget))
            ->when($request->filled('used_budget'), fn($q) => $q->where('used_budget', '>=', $request->used_budget))
            ->when($request->filled('pending_budget'), fn($q) => $q->where('pending_budget', '>=', $request->pending_budget))
            ->select('xero_accounts.*')
            ->with('department:id,name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('XeroAccount/Index', [
            'accounts' => $accounts,
            'departments' => CacheHelper::Cache('departments'),
            'xero_api' => CacheHelper::CacheObj('xeroApi'),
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
        $page = session('currentPage');
        $request->validate([
            'code' => 'required|string|max:255|unique',
            'name' => 'required|string|max:255',
            'department_id' => 'required|int',
            'annual_budget' => 'required|numeric|min:1|max:9223372036854775807',
            'used_budget' => 'required|numeric|min:0|max:9223372036854775807',
        ]);

        $date = Carbon::now();
        
        $xero_account = XeroAccount::create([
            'code' => $request->code,
            'name' => $request->name,
            'department_id' => $request->department_id,
            'annual_budget' => $request->annual_budget,
            'used_budget' => $request->used_budget,
            'created_at' => $date,
            'updated_at' => $date
        ]);      

        return to_route('xero_account.show', ['page' => $page, 'xero_account' => $xero_account->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(XeroAccount $xero_account)
    {
        $page = session('currentPage');
        $xero_account->load('department');
        return Inertia::render('XeroAccount/Show', [
            'xero_account' => $xero_account,
            'departments' => CacheHelper::Cache('departments'),
            'currentPage' => $page,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(XeroAccount $xero_account)
    {
        $page = session('currentPage');
        $xero_account->load('department');
        return Inertia::render('XeroAccount/Edit', [
            'xero_account' => $xero_account,
            'departments' => CacheHelper::Cache('departments'),
            'currentPage' => $page,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, XeroAccount $xero_account)
    {
        $page = session('currentPage');
        $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('xero_accounts')->ignore($xero_account->id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('xero_accounts')->ignore($xero_account->id),
            ],
            'department_id' => 'required|int',
            'annual_budget' => 'numeric|min:0|max:9223372036854775807',
            'used_budget' => 'numeric|min:0|max:9223372036854775807',
            'pending_budget' => 'numeric|min:0|max:9223372036854775807',
        ]);
        $date = Carbon::now();
        
        $xero_account->update([
            'code' => $request->code,
            'name' => $request->name,
            'department_id' => $request->department_id,
            'annual_budget' => $request->annual_budget ?? 0.00,
            'used_budget' => $request->used_budget ?? 0.00,
            'pending_budget' => $request->pending_budget ?? 0.00,
            'updated_at' => $date
        ]);

        return to_route('xero_account.index', ['page' => $page]);
    }

    public function bulk_update(Request $request)
    {
        $request->validate([
            'xero_accounts' => 'required|array|min:1',
            'xero_accounts.*.code' => 'required|int',
            'xero_accounts.*.name' => 'required|string|max:255',
            'xero_accounts.*.department_id' => 'required|int',
            'xero_accounts.*.annual_budget' => 'numeric|min:0|max:9223372036854775807',
            'xero_accounts.*.used_budget' => 'numeric|min:0|max:9223372036854775807',
        ]);        
        
        $xero_account_ids = [];

        //Xero Account IDs to Update
        foreach($request->xero_accounts as $xero_account)
        {
            array_push($xero_account_ids, $xero_account['id']);
        }

        //Find incomplete Details & Group By xero_account_id
        $complete_id = CacheHelper::CacheFindObj('statuses', 'name', 'Complete')['id'];
        $details = PurchaseOrderDetail::join('purchase_orders as po', 'purchase_order_details.purchase_order_id', 'po.id')
        ->where('po.status_id', '!=', $complete_id)
        ->whereIn('xero_account_id', $xero_account_ids)
        ->get(['xero_account_id', 'amount'])
        ->toArray();
        $xero_accounts = [];

        //Combine Details on xero_account_id to get the sum of pending
        foreach($details as $det)
        {
            $xero_accounts[$det['xero_account_id']] = (array_key_exists($det['xero_account_id'], $xero_accounts) === false ? 0 : $xero_accounts[$det['xero_account_id']]) + $det['amount'];
        }

        $upd_accounts = [];

        //Set pending_budget for Each Account Update
        foreach($request->xero_accounts as $xero_account)
        {
            $xero_account['pending_budget'] = (array_key_exists($xero_account['id'], $xero_accounts) === false ? 0 : $xero_accounts[$xero_account['id']]);
            array_push($upd_accounts, $xero_account);

            CacheHelper::Cache('xeroAccounts', false, $xero_account);
        }
        
        $ret = DBHelper::BulkUpdateTable('xero_accounts', array_values($upd_accounts), ['code', 'name', 'department_id', 'annual_budget', 'used_budget', 'pending_budget']);

        return ['updated' => $ret['updated'], 'accounts' => $upd_accounts];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, XeroAccount $xero_account)
    {
        $page = session('currentPage');
        $name = $xero_account->name;
        
        $xero_account->delete();

        session()->flash('success', "Xero Account {$name} was deleted");

        return to_route('xero_account.index', ['page' => $page]);
    }
}
