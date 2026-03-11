<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Helpers\CacheHelper;
use App\Helpers\DBHelper;
use App\Helpers\MailHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    public function __construct()
    {
        // Authorize using the LeaveRequestPolicy
        $this->authorizeResource(LeaveRequest::class, 'leave_request');
    }

    /**
     * Display a listing of the user's leave requests.
     */
    public function index(Request $request)
    {
        $user = Auth::User();
        $view_all = $user->admin ? true : ($user->role->permissions['leave_request'] ?? 0) > 5;
        $dept_id = CacheHelper::CacheFindObj('departments', 'head_id', $user->staff_id ?? 0) ?? CacheHelper::CacheFindObj('departments', 'acting_head_id', $user->staff_id ?? 0) ?? -1;
        
        $sort = $request->input('sort', 'start_date');
        $sort_direction = $request->input('sort_direction', 'asc');
        $page = $request->query('page', 1);
        
        // Capture Calendar Toggles
        $isCalendar = $request->boolean('calendar', true); 
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        session()->put('currentPage', $page);
        session()->put('approved', $request->approved);

        switch($sort) {
            case 'department': $sort = 'department.name'; break;
            case 'status': $sort = 'status.name'; break;
            case 'requestor': $sort = 'requestor.first_name'; break;
            case 'approver': $sort = 'approver.first_name'; break;
        } 

        // Boundary Logic
        if ($isCalendar) {
            $start_date = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $end_date = $start_date->copy()->endOfMonth();
        } else {
            $start_date = now();
            $end_date = now()->addYear();
        }

        // Smart Search Date Overrides
        $field = str_replace(' ', '_', strtolower($request->field));
        if ($field === 'start_date' && $request->search) {
            try { $start_date = Carbon::createFromFormat('m/d/Y', $request->search); } catch(\Exception $e){}
        } else if ($field === 'end_date' && $request->search) {
            try { $end_date = Carbon::createFromFormat('m/d/Y', $request->search); } catch(\Exception $e){}
        }

        $approved_id = CacheHelper::CacheFindObj('statuses', 'name', 'Approved')['id'] ?? null;

        $query = LeaveRequest::query()
            ->when($isCalendar, function($q) use ($start_date, $end_date) {
                $q->where(function($sub) use ($start_date, $end_date) {
                    $sub->whereBetween('start_date', [$start_date, $end_date])
                        ->orWhereBetween('end_date', [$start_date, $end_date])
                        ->orWhere(function($inner) use ($start_date, $end_date) {
                            $inner->where('start_date', '<=', $start_date)
                                  ->where('end_date', '>=', $end_date);
                        });
                });
            })
            ->when(!$isCalendar, function($q) use ($start_date, $end_date) {
                $q->whereDate('start_date', '>=', $start_date)
                  ->where('end_date', '<=', $end_date);
            })
            ->where('status_id', ($request->approved === 'true' ? '=': '<>'), $approved_id)
            ->join('departments as department', 'leave_requests.department_id', 'department.id')
            ->join('categories as status', 'leave_requests.status_id', 'status.id')
            ->join('leave_types as ltype', 'leave_requests.leave_type_id', 'ltype.id')
            ->join('users as requestor', 'leave_requests.user_id', 'requestor.id')
            ->join('users as approver', 'leave_requests.approver_id', 'approver.id')
            ->when($field === 'department', fn($q) => $q->where('leave_requests.department_id', '=', $request->id))
            ->when($field === 'leave_type', fn($q) => $q->where('leave_requests.leave_type_id', '=', $request->id))
            ->when($field === 'status', fn($q) => $q->where('leave_requests.status_id', '=', $request->id))
            ->when($field === 'approver', fn($q) => $q->where('leave_requests.approver_id', '=', $request->id))
            ->when($field === 'requestor', fn($q) => $q->where('leave_requests.user_id', '=', $request->id))
            ->when($field === 'text', fn($q) => $q->where(fn($g) => $g
                ->where('requestor.first_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('requestor.last_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('leave_requests.reason', 'LIKE', '%' . $request->search . '%')))
            ->when($view_all === false, fn($q) => $q->where(fn($g) => $g->where('leave_requests.user_id', '=', $user->id)->orWhere('leave_requests.department_id', '=', $dept_id)))
            ->select('leave_requests.*')
            ->with(['department:id,name', 'status:id,name', 'ltype:id,name', 'requestor:id,first_name,last_name', 'approver:id,first_name,last_name'])
            ->orderBy($sort, $sort_direction);

        if ($isCalendar) {
            $leave_requests = $query->get();
            $requests = []; // Keep payload light for calendar mode
        } else {
            $leave_requests = $query->paginate(30)->withQueryString();
            
            // Restore the subset for SmartSearch DB
            $requests = LeaveRequest::join('users as requestor', 'leave_requests.user_id', 'requestor.id')
                ->when($view_all === false, fn($q) => $q->where('leave_requests.user_id', '=', $user->id)->orWhere('leave_requests.department_id', '=', $dept_id))
                ->orderBy('start_date', 'asc')
                ->take(100)
                ->get(['leave_requests.id', 'leave_requests.start_date', 'leave_requests.end_date', 'leave_requests.approved_date', 'leave_requests.reason', 
                       'requestor.id', 'requestor.first_name', 'requestor.last_name'])->toArray();
        }

        $holidays = Holiday::where(function($q) use ($start_date, $end_date) {
                $q->whereBetween('holiday_date', [$start_date, $end_date])
                  ->orWhere('is_recurring', true);
            })
            ->orderBy('holiday_date', 'asc')
            ->get();

        return Inertia::render('LeaveRequest/Index', [
            'leave_requests' => $leave_requests,            
            'departments' => CacheHelper::Cache('departments'),
            'leave_types' => CacheHelper::Cache('leaveTypes'),
            'statuses' => CacheHelper::Cache('statuses'),
            'approvers' => CacheHelper::Cache('deptHeads'),
            'requests' => $requests,
            'holidays' => $holidays,
        ]);
    }

    /**
     * Show the form for creating a new leave request.
     */
    public function create()
    {
        $page = session('currentPage');
        $approved = session('approved');
        $user = CacheHelper::User();
                
        $defaultDepts = array_column(CacheHelper::CacheFind('deptUsers', 'user_id', [$user->id]), 'dept_id');
        $canEdit = $user->admin ? true : $user->role->permissions['leave_type'] > 5;
        $departments = [];
        if($canEdit == false)
            $departments = CacheHelper::CacheFind('departments', 'id', $defaultDepts);
        else
            $departments = CacheHelper::Cache('departments');

        return back()->with('modal', [
            'component' => 'LeaveRequest/Create',
            'props' => [
                'form_input_groups' => LeaveRequest::formInputGroups(),
                'departments' => $departments,
                'statuses' => CacheHelper::CacheFind('statuses', 'name', ['Awaiting Approval']),
                'leave_types' => CacheHelper::Cache('leaveTypes'),
                'currentPage' => $page,
                'defaultDepts' => $defaultDepts,
                'approved' => $approved,
                'submit_route' => route('leave_request.store'),
            ]
        ]);
    }

    /**
     * Store a newly created leave request in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);

        $validated['total_days'] = $this->calculateTotalDays(
            Carbon::parse($request->start_date),
            Carbon::parse($request->end_date)
        );
        
        $validated['user_id'] = CacheHelper::User();

        $leaveRequest = LeaveRequest::create($validated);

        return back()->with('success', 'Leave request for ' . $leaveRequest->total_days . ' days submitted.');
    }

    /**
     * Show the form for editing the specified leave request.
     */
    public function edit(LeaveRequest $leave_request)
    {
        $page = session('currentPage');
        $approved = session('approved');
        // Ensure user can't edit a request that is already approved/actioned
        $user = CacheHelper::User();
        $canEdit = $user->admin ? true : $user->role->permissions['leave_type'] > 5;
        if ($leave_request->date_approved && !$canEdit) {
            return back()->with('error', 'Actioned leave requests cannot be modified.');
        }

        $defaultDepts = array_column(CacheHelper::CacheFind('deptUsers', 'user_id', [$user->id]), 'dept_id');
        $departments = [];
        if($canEdit == false)
            $departments = CacheHelper::CacheFind('departments', 'id', $defaultDepts);
        else
            $departments = CacheHelper::Cache('departments');

        $leave_request->load('department:id,name', 'status:id,name', 'leave_type:id,name',        
            'user:id,first_name,last_name', 'approver:id,first_name,last_name');

        return back()->with('modal', [
            'component' => 'LeaveRequest/Edit',
            'props' => [
                'form_input_groups' => LeaveRequest::formInputGroups(),
                'leave_request' => $leave_request,
                'departments' => $departments,
                'statuses' => CacheHelper::CacheFind('statuses', 'name', ['Awaiting Approval']),
                'leave_types' => CacheHelper::Cache('leaveTypes'),
                'currentPage' => $page,
                'defaultDepts' => $defaultDepts,
                'approved' => $approved,
                'submit_route' => route('leave_request.update', $leave_request->id),
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(LeaveRequest $leave_request)
    {
        $page = session('currentPage');
        $approved = session('approved');
        $leave_request->load('department:id,name', 'status:id,name', 'leave_type:id,name',        
            'user:id,first_name,last_name', 'approver:id,first_name,last_name');

        return back()->with('modal', [
            'component' => 'LeaveRequest/Show',
            'props' => [
                'form_input_groups' => LeaveRequest::formInputGroups(),
                'leave_request' => $leave_request,
                'statuses' => CacheHelper::CacheFind('statuses', 'name', ['Approved', 'Denied']),
                'currentPage' => $page,
                'approved' => $approved,
            ]
        ]);
    }

    /**
     * Update the specified leave request in storage.
     */
    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        $user = CacheHelper::User();
        $canEdit = $user->admin ? true : $user->role->permissions['leave_type'] > 5;
        if ($leaveRequest->date_approved && !$canEdit) {
            return back()->with('error', 'Actioned leave requests cannot be modified.');
        }

        $validated = $this->validateRequest($request, $leaveRequest->id);

        $validated['total_days'] = $this->calculateTotalDays(
            Carbon::parse($request->start_date),
            Carbon::parse($request->end_date)
        );

        $leaveRequest->update($validated);

        return back()->with('success', 'Leave request updated successfully.');
    }

    /**
     * Remove the specified leave request from storage (Permanent Delete).
     */
    public function destroy(LeaveRequest $leaveRequest)
    {
        // Logic check: only allow deletion of pending requests or by admins
        $user = CacheHelper::User();
        $canEdit = $user->admin ? true : $user->role->permissions['leave_type'] > 5;
        if ($leaveRequest->date_approved && !$canEdit) {
            return back()->with('error', 'You cannot delete a request that has already been processed.');
        }

        $leaveRequest->delete();

        return back()->with('success', 'Leave request permanently removed.');
    }

    /**
     * Internal validation logic shared by store and update.
     */
    protected function validateRequest(Request $request, $id = null)
    {
        return $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'reason' => 'nullable|string',
        ]);
    }

    /**
     * Logic to calculate leave duration as a decimal.
     */
    private function calculateTotalDays(Carbon $start, Carbon $end): float
    {
        $holidays = Holiday::whereBetween('holiday_date', [$start->toDateString(), $end->toDateString()])
            ->pluck('holiday_date')
            ->map(fn($date) => $date->format('Y-m-d'))
            ->toArray();

        $totalDays = 0.0;
        $period = CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->startOfDay());

        foreach ($period as $date) {
            if ($date->isWeekend() || in_array($date->format('Y-m-d'), $holidays)) {
                continue;
            }

            $workStart = $date->copy()->setHour(8)->setMinute(0);
            $workEnd = $date->copy()->setHour(17)->setMinute(0);
            
            $actualStart = $date->isSameDay($start) ? ($start->gt($workStart) ? $start : $workStart) : $workStart;
            $actualEnd = $date->isSameDay($end) ? ($end->lt($workEnd) ? $end : $workEnd) : $workEnd;

            if ($actualStart->lt($actualEnd)) {
                $hours = $actualStart->diffInMinutes($actualEnd) / 60;
                $dayDecimal = min($hours, 8) / 8;
                $totalDays += $dayDecimal;
            }
        }

        return round($totalDays, 2);
    }
}