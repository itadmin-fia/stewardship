<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Department;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use Barryvdh\Debugbar\ServiceProvider;
use DebugBar\DebugBar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class PurchaseOrderController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(PurchaseOrder::class, 'purchase_order');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'description');
        $sort_direction = $request->input('sort_direction', 'asc');
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);

        if($sort == 'department')
            $sort = 'departments.name';
        
        $purchase_orders = PurchaseOrder::leftJoin('departments', 'purchase_orders.department_id', 'departments.id')
            ->when($request->filled('department'), fn($q) => $q->where('departments.name', 'LIKE', '%' . $request->department . '%'))
            ->when($request->filled('description'), fn($q) => $q->where('description', 'LIKE', '%' . $request->description . '%'))
            ->select('purchase_orders.id', 'description', 'date', 'supplier', 'department_id')
            ->with('department:id,name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('PurchaseOrder/Index', [
            'purchase_orders' => $purchase_orders,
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
            'details' => $details,
            'currentPage' => $page,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $page = session('currentPage');
        $request->validate([
            'description' => 'required|string|max:255',
            'department_id' => 'required|int',
            'date' => 'required|date',
            'supplier' => 'required|string|max:255',
            'details.*.qty' => 'required|int|gt:0',
            'details.*.item_description' => 'required|string|max:255',
            'details.*.amount' => 'required|numeric|gt:0',
            'details.*.date_required' => 'required|date',
            'details.*.priority_id' => 'required|int',
            'details.*.account' => 'required|string|max:255',
            'details.*.status_id' => 'required|int'
        ]);
        
        $new = PurchaseOrder::create([
            'description' => $request->description,
            'department_id' => $request->department_id,
            'date' => $request->date,
            'supplier' => $request->supplier
        ]);

        foreach($request->details as $det)
        {
            dd($det);
            PurchaseOrderDetail::create([
                'purchase_order_id' => $new->id,
                'qty' => $det->qty,
                'item_description' => $det->item_description,
                'amount' => $det->amount,
                'date_required' => $det->date_required,
                'priority_id' => $det->priority_id,
                'account' => $det->account,
                'status_id' => $det->status_id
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
        return Inertia::render('PurchaseOrder/Show', [
            'purchase_order' => $purchase_order->load('department:id,name'),
            'departments' => fn() => Department::select('id', 'name')->get(),
            'priorities' => fn() => Category::where('type', 'priority')->select('id', 'name')->get(),
            'statuses' => fn() => Category::where('type', 'status')->select('id', 'name')->get(),
            'details' => fn() => PurchaseOrderDetail::where('id'),
            'currentPage' => $page,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseOrder $purchase_order)
    {   
        $page = session('currentPage');
        return Inertia::render('PurchaseOrder/Edit', [
            'purchase_order' => $purchase_order,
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
            'description' => 'required|string|max:255',
            'department_id' => 'required|int',
            'date' => 'required|datetime',
        ]);
        
        $purchase_order->update([
            'description' => $request->description,
            'department_id' => $request->department_id,
            'date' => $request->date,
        ]);

        return to_route('purchase_order.index', ['page' => $page]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, PurchaseOrder $purchase_order)
    {       
        $page = session('currentPage');
        $purchase_order->delete();

        session()->flash('success', "Purchase was deleted");

        return to_route('purchase_order.index', ['page' => $page]);
    }
}
