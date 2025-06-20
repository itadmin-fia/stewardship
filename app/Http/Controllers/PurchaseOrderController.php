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
        
        $purchase_orders = PurchaseOrder::leftJoin('departments', 'purchase_orders.department_id', 'departments.id')
            ->when($request->filled('description'), fn($q) => $q->where('description', 'LIKE', '%' . $request->description . '%'))
            ->select('purchase_orders.id', 'description', 'head_id', 'acting_head_id')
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
        $details = [];

        return Inertia::render('PurchaseOrder/Create', [
            'departments' => fn() => Department::select('id', 'name')->get(),
            'priorities' => fn() => Category::where('type', 'priority')->select('id', 'name')->get(),
            'statuses' => fn() => Category::where('type', 'status')->select('id', 'name')->get(),
            'details' => $details
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'description' => 'required|string|max:255',
            'department_id' => 'required|int',
            'date' => 'required|datetime',
            'supplier' => 'required|string|max:255',
        ]);
        
        PurchaseOrder::create([
            'description' => $request->description,
            'department_id' => $request->department_id,
            'date' => $request->date,
            'supplier' => $request->supplier
        ]);
        
        return to_route('purchase_order.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseOrder $purchase_order)
    {
        return Inertia::render('PurchaseOrder/Show', [
            'department' => $purchase_order->load('department:id,name'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseOrder $purchase_order)
    {   
        return Inertia::render('PurchaseOrder/Edit', [
            'purchase_order' => $purchase_order,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseOrder $purchase_order)
    {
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

        return to_route('purchase_order.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, PurchaseOrder $purchase_order)
    {       
        $purchase_order->delete();

        session()->flash('success', "Purchase was deleted");

        return to_route('purchase_order.index');
    }
}
