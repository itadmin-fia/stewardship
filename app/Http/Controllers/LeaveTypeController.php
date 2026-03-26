<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Helpers\CacheHelper;

class LeaveTypeController extends Controller
{
        public function __construct()
    {
        $this->authorizeResource(LeaveType::class, 'leave_type');
    }

    /**
     * Display a listing of leave types.
     */
    public function index(Request $request)
    {
        $user = Auth::User();
        $view = $user->admin ? true : $user->role->permissions['leave_type'] > 0;
        $sort = $request->input('sort', 'name');
        $sort_direction = $request->input('sort_direction', 'asc');
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);

        $field = str_replace(' ', '_', strtolower($request->field));
        $leave_types = LeaveType::when($view === false, fn($q) => $q->where('id', '=', -1)) //Short Circuit Data Visibility if no permission and somehow get this to fire.
            ->when($field === 'name', fn($q) => $q->where('id', '=', $request->id))
            ->when($field === 'text', fn($q) => $q->where('name', 'LIKE', '%' . $request->search . '%'))
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();
        $all_types = LeaveType::when($view === false, fn($q) => $q->where('id', '=', -1))->take(100)->get(['id', 'name'])->toArray();

        return Inertia::render('LeaveType/Index', [
            'leave_types' => $leave_types, 
            'all_types' => $all_types,
        ]);
    }

    /**
     * Show the form for creating a new leave type.
     */
    public function create()
    {
        return back()->with('modal', [
        'component' => 'LeaveType/Create',
        'props' => [
            'form_input_groups' => LeaveType::formInputGroups(),
            'submit_route' => route('leave_type.store'),
        ]]);
    }

    /**
     * Store a newly created leave type.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types,name',
            'requires_attachment' => 'boolean',
            'is_paid' => 'boolean',
            'allow_negative_balance' => 'boolean',
            'color' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
        ]);

        $leaveType = LeaveType::create($validated);

        CacheHelper::Cache('leaveTypes', false, $leaveType);

        return back()->with('success', $leaveType->name . ' created successfully.');
    }

    /**
     * Show the form for editing the specified leave type.
     */
    public function edit(LeaveType $leaveType)
    {
        return back()->with('modal', [
        'component' => 'LeaveType/Edit',
        'props' => [
            'leave_type' => $leaveType,
            'form_input_groups' => LeaveType::formInputGroups(),
            'submit_route' => route('leave_type.update', $leaveType->id),
        ]]);
    }

    /**
     * Update the specified leave type.
     */
    public function update(Request $request, LeaveType $leaveType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types,name,' . $leaveType->id,
            'requires_attachment' => 'boolean',
            'is_paid' => 'boolean',
            'allow_negative_balance' => 'boolean',
            'color' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
        ]);

        $leaveType->update($validated);

        CacheHelper::Cache('leaveTypes', false, $leaveType);

        return back()->with('success', $leaveType->name . ' updated successfully.');
    }

    /**
     * Remove the specified leave type (Soft Delete).
     */
    public function destroy(LeaveType $leaveType)
    {
        $deleted = $leaveType->delete();

        // Only refresh the cache if we just removed a future holiday
        if ($deleted) {
            CacheHelper::Cache('leaveTypes', true);
        }

        return back()->with('success', 'Leave Type removed.');
    }
}