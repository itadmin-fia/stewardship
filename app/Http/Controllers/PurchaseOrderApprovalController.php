<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Department;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\PurchaseOrderApproval;
use App\Models\XeroAccount;
use Barryvdh\Debugbar\Facades\Debugbar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class PurchaseOrderApprovalController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(PurchaseOrderApproval::class, 'purchase_order');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $view_all = $user->admin ? true : $user->role->permissions['purchase_order'] = 5;
        $sort = $request->input('sort', 'description');
        $sort_direction = $request->input('sort_direction', 'asc');
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);

        if($sort == 'department')
            $sort = 'departments.name';
        if($sort == 'status')
            $sort = 'status.name';
        if($sort == 'priority')
            $sort = 'priority.name';    

        $days90 = Carbon::now()->subDays(90);
        $date = $days90;
        $date_required = $days90;
        try{
            $date = Carbon::createFromFormat('Y-m-d', $request->date);
        }
        catch(\Exception $e){
            //echo $e;
        }
        try{
            $date_required = Carbon::createFromFormat('Y-m-d', $request->date_required);
        }
        catch(\Exception $e){
            //echo $e;
        }
        
        
        $purchase_order_approvals = PurchaseOrderApproval::join('purchase_orders', 'purchase_order_approvals.purchase_order_id', 'purchase_orders.id')
            ->join('departments', 'purchase_order_approvals.department_id', 'departments.id')
            ->join('categories as department_status', 'purchase_order_approvals.department_status_id', 'department_status.id')
            ->join('categories as business_status', 'purchase_order_approvals.business_status_id', 'business_status.id')
            ->join('users as department_user', 'purchase_order_approvals.department_user_id', 'id')
            ->join('users as business_user', 'purchase_order_approvals.business_user_id', 'id')
            ->when($request->filled('department'), fn($q) => $q->where('purchase_order_approvals.department_id', '=', $request->department))
            ->when($request->filled('description'), fn($q) => $q->where('purchase_orders.description', 'LIKE', '%' . $request->description . '%'))
            ->when($request->filled('department_status'), fn($q) => $q->where('department_status_id', '=', $request->department_status))
            ->when($request->filled('business_status'), fn($q) => $q->where('business_status_id', '=', $request->business_status))
            ->when($view_all === false, fn($q) => $q->where('purchase_order_approvals.department_user_id', '=', $user->id))
            ->where('purchase_order_approvals.approved', '=', false)
            ->select('purchase_order_id', 'description', 'date', 'date_required', 'supplier', 'department_id', 'status_id', 'priority_id', 'user_id')
            ->with('department:id,name,head_id,acting_head_id')
            ->with('department_status:id,name')
            ->with('business_status:id,name')
            ->with('department_user:id,first_name,last_name')
            ->with('business_user:id,first_name,last_name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('PurchaseOrderApproval/Index', [
            'purchase_order_approvals' => $purchase_order_approvals,
            'departments' => fn() => Department::select('id', 'name')->get(),
            'statuses' => fn() => Category::where('type', 'status')->select('id', 'name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $page = session('currentPage');
        $details = [];

        return Inertia::render('PurchaseOrder/Create', [
            'departments' => fn() => Department::select('id', 'name')->get(),
            'priorities' => fn() => Category::where('type', 'priority')->select('id', 'name')->get(),
            'statuses' => fn() => Category::where('type', 'status')->select('id', 'name')->get(),
            'accounts' => fn() => XeroAccount::select('id', 'name')->get(),
            'details' => $details,
            'currentPage' => $page,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $user = Auth::user();
        $page = session('currentPage');
        $request->validate([
            'department_id' => 'required|int',
            'description' => 'required|string|max:255',            
            'date' => 'required|date',
            'date_required' => 'required|date',            
            'supplier' => 'required|string|max:255',
            'priority_id' => 'required|int',
            'status_id' => 'required|int',
            'details.*.qty' => 'required|int|gt:0',
            'details.*.item_description' => 'required|string|max:255',
            'details.*.amount' => 'required|numeric|gt:0',
            'details.*.xero_account_id' => 'required|int',
            'details.*.status_id' => 'required|int'
        ]);
        
        $new = PurchaseOrder::create([            
            'department_id' => $request->department_id,
            'description' => $request->description,
            'date' => $request->date,
            'date_required' => $request->date_required,
            'supplier' => $request->supplier,
            'priority_id' => $request->priority_id,
            'status_id' => $request->status_id,
            'user_id'=> $user->id
        ]);

        foreach($request->details as $det)
        {
            Debugbar::info($det);
            PurchaseOrderDetail::create([
                'purchase_order_id' => $new->id,
                'qty' => $det['qty'],
                'item_description' => $det['item_description'],
                'amount' => $det['amount'],
                'xero_account_id' => $det['xero_account_id'],
                'status_id' => $det['status_id']
            ]);
        }
        
        return to_route('purchase_order.index', ['page' => $page]);
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseOrder $purchase_order)
    {
        $page = session('currentPage');
        $purchase_order->load('department:id,name', 'status:id,name', 'priority:id,name',
            'details:id,purchase_order_id,qty,item_description,amount,xero_account_id,status_id', 
            'details.xero_account:id,name', 'details.status:id,name');
        Debugbar::info($purchase_order);
        return Inertia::render('PurchaseOrder/Show', [
            'purchase_order' => $purchase_order,
            'currentPage' => $page,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseOrder $purchase_order)
    {   
        $page = session('currentPage');
        $purchase_order->load('department:id,name', 'status:id,name', 'priority:id,name',
            'details:id,purchase_order_id,qty,item_description,amount,xero_account_id,status_id', 
            'details.xero_account:id,name', 'details.status:id,name');
        Debugbar::info($purchase_order);
        return Inertia::render('PurchaseOrder/Edit', [
            'purchase_order' => $purchase_order,
            'departments' => fn() => Department::select('id', 'name')->get(),
            'priorities' => fn() => Category::where('type', 'priority')->select('id', 'name')->get(),
            'statuses' => fn() => Category::where('type', 'status')->select('id', 'name')->get(),
            'accounts' => fn() => XeroAccount::select('id', 'name')->get(),
            'currentPage' => $page,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseOrder $purchase_order)
    {
        $page = session('currentPage');
        $request->validate([
            'department_id' => 'required|int',
            'description' => 'required|string|max:255',            
            'date' => 'required|date',
            'date_required' => 'required|date',            
            'supplier' => 'required|string|max:255',
            'priority_id' => 'required|int',
            'status_id' => 'required|int',
            'details.*.qty' => 'required|int|gt:0',
            'details.*.item_description' => 'required|string|max:255',
            'details.*.amount' => 'required|numeric|gt:0',
            'details.*.xero_account_id' => 'required|int',
            'details.*.status_id' => 'required|int'
        ]);

        $old_detail_ids = PurchaseOrderDetail::where('purchase_order_id', $purchase_order->id)->pluck('id')->toArray();
        Debugbar::info($old_detail_ids);
        
        $purchase_order->update([            
            'department_id' => $request->department_id,
            'description' => $request->description,
            'date_required' => $request->date_required,
            'supplier' => $request->supplier,
            'priority_id' => $request->priority_id,
            'status_id' => $request->status_id
        ]);

        foreach($request->details as $det)
        {
            if($det['id'] > 0)
            {
                if (($key = array_search($det['id'], $old_detail_ids)) !== false) {
                    unset($old_detail_ids[$key]);
                }

                $upd = PurchaseOrderDetail::where('id', $det['id']);
                $upd->update([
                    'qty' => $det['qty'],
                    'item_description' => $det['item_description'],
                    'amount' => $det['amount'],
                    'xero_account_id' => $det['xero_account_id'],
                    'status_id' => $det['status_id']
                ]);
            }
            else
            {
                PurchaseOrderDetail::create([
                    'purchase_order_id' => $purchase_order->id,
                    'qty' => $det['qty'],
                    'item_description' => $det['item_description'],
                    'amount' => $det['amount'],
                    'xero_account_id' => $det['xero_account_id'],
                    'status_id' => $det['status_id']
                ]);
            }      
        }

        PurchaseOrderDetail::destroy($old_detail_ids);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, PurchaseOrder $purchase_order)
    {       
        $page = session('currentPage');
        $purchase_order->delete();

        session()->flash('success', "Purchase Order was deleted");

        return to_route('purchase_order.index', ['page' => $page]);
    }
}
