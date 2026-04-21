<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Helpers\CacheHelper;
use App\Helpers\MailHelper;
use App\Models\Notification;
use App\Models\ObjectComment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Department;
use App\Models\User;
use App\Models\GoogleApi;
use Illuminate\Support\Facades\Log;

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
        $dept_id = CacheHelper::CacheFindObj('departments', 'approver_id', $user->staff_id ?? 0) ?? CacheHelper::CacheFindObj('departments', 'head_id', $user->staff_id ?? 0) ?? CacheHelper::CacheFindObj('departments', 'acting_head_id', $user->staff_id ?? 0) ?? -1;
        
        $sort = $request->input('sort', 'start_date');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        // Capture Calendar Toggles
        $isCalendar = $request->boolean('calendar', true); 
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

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
            $start_date = now()->addYear(-1);
            $end_date = now()->addYear();
        }

        // Smart Search Date Overrides
        $field = str_replace(' ', '_', strtolower($request->field));
        if ($field === 'start_date' && $request->search) {
            try { $start_date = Carbon::createFromFormat('m/d/Y', $request->search); } catch(\Exception $e){}
        } else if ($field === 'end_date' && $request->search) {
            try { $end_date = Carbon::createFromFormat('m/d/Y', $request->search); } catch(\Exception $e){}
        }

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
            ->when($request->has('approved'), fn($q) => $q->where('status_id', ($request->approved === 'true' ? '=': '<>'), CacheHelper::approved_id()))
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
            ->when($view_all === false, fn($q) => $q->where(fn($g) => $g->where('leave_requests.user_id', '=', $user->id)->orWhere('leave_requests.department_id', '=', $dept_id)
                ->when($isCalendar, fn($inner) => 
                $inner->orWhereNotNull('leave_requests.approved_date')
            )))
            ->select('leave_requests.*')
            ->with(['department:id,name', 'status:id,name', 'leave_type:id,name,color', 'user:id,first_name,last_name', 'approver:id,first_name,last_name'])
            ->orderBy($sort, $sort_direction);

        if ($isCalendar) 
        {
            $leave_requests = $query->get();
            $requests = []; // Keep payload light for calendar mode
        } 
        else 
        {
            $leave_requests = $query->paginate(30)->withQueryString();
            
            // Restore the subset for SmartSearch DB
            $requests = LeaveRequest::with('user:id,first_name,last_name')
                ->when($view_all === false, function($q) use ($user, $dept_id) {
                    $q->where(function($sub) use ($user, $dept_id) {
                        $sub->where('user_id', $user->id)
                            ->orWhere('department_id', $dept_id);
                    });
                })
                ->orderBy('start_date', 'asc')
                ->take(100)
                ->get();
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
    public function create(Request $request)
    {
        $user = CacheHelper::User();
                
        $defaultDepts = array_column(CacheHelper::CacheFind('deptUsersRollup', 'user_id', [$user->id]), 'dept_id');
        $canEdit = $user->admin ? true : ($user->role->permissions['leave_type'] ?? 0) > 5;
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
                'defaultDepts' => $defaultDepts,
                'submit_route' => route('leave_request.store'),
                'initial_date' => $request->query('date', Carbon::today()->format('YYYY-MM-DD')),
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
        
        $validated['user_id'] = CacheHelper::User()->id;
        $department = Department::where('id', '=', $validated['department_id'])->first();
        $dept_staff_id = $department?->leave_approver_id ?? $department?->acting_head_id ?? $department->head_id;
        $dept_user = User::where('staff_id', '=', $dept_staff_id)->first(); 
            
        $validated['approver_id'] = $dept_user->id;
        $validated['status_id'] = CacheHelper::awaiting_id();

        $leave_request = LeaveRequest::create($validated);

        $this->set_approval($leave_request);

        return back()->with([
            'success' => 'Leave request submitted.',
            'id' => $leave_request->id,
        ]);
    }

    /**
     * Show the form for editing the specified leave request.
     */
    public function edit(LeaveRequest $leave_request)
    {
        // Ensure user can't edit a request that is already approved/actioned
        $user = CacheHelper::User();
        $canEdit = $user->admin ? true : ($user->role->permissions['leave_type'] ?? 0) > 5;
        if ($leave_request->date_approved && !$canEdit) {
            return back()->with('error', 'Actioned leave requests cannot be modified.');
        }

        $defaultDepts = array_column(CacheHelper::CacheFind('deptUsersRollup', 'user_id', [$user->id]), 'dept_id');
        $departments = [];
        if($canEdit == false)
            $departments = CacheHelper::CacheFind('departments', 'id', $defaultDepts);
        else
            $departments = CacheHelper::Cache('departments');

        $leave_request->load('department:id,name', 'status:id,name', 'leave_type:id,name',        
            'user:id,first_name,last_name', 'approver:id,first_name,last_name');

        $leave_request->setAppends(['formatted_start_date', 'formatted_end_date','start_date_form', 'end_date_form']);

        return back()->with('modal', [
            'component' => 'LeaveRequest/Edit',
            'props' => [
                'leave_request' => $leave_request,
                'departments' => $departments,
                'statuses' => CacheHelper::CacheFind('statuses', 'name', ['Awaiting Approval']),
                'leave_types' => CacheHelper::Cache('leaveTypes'),
                'defaultDepts' => $defaultDepts,
                'submit_route' => route('leave_request.update', $leave_request->id),
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(LeaveRequest $leave_request)
    {
        $leave_request->load('department:id,name', 'status:id,name', 'leave_type:id,name',        
            'user:id,first_name,last_name', 'approver:id,first_name,last_name');

        return back()->with('modal', [
            'component' => 'LeaveRequest/Show',
            'props' => [
                'form_input_groups' => LeaveRequest::formInputGroups(),
                'leave_request' => $leave_request,
                'statuses' => CacheHelper::CacheFind('statuses', 'name', ['Approved', 'Denied']),
            ]
        ]);
    }

    /**
     * Update the specified leave request in storage.
     */
    public function update(Request $request, LeaveRequest $leave_request)
    {
        $user = CacheHelper::User();
        $canEdit = $user->admin ? true : ($user->role->permissions['leave_type'] ?? 0) > 5;

        // Check if this is a Status Update (Approval/Denial via Comment)
        if ($request->has('comment')) {
            
            $request->validate([
                'id' => 'required|int',   
                'comment' => 'required|string|max:255',            
                'status_id' => 'required|int',       
            ]);

            // 1. Validate that the current user is the one assigned to approve this
            if ($leave_request->approver_id !== $user->id && !$user->admin) {
                return back()->with('error', 'You are not authorized to approve or deny this specific request.');
            }

            // 2. Perform the status update
            $leave_request->approver_id = $user->id;
            $leave_request->status_id = $request->status_id;
            $leave_request->approved_date = ($request->status_id === CacheHelper::approved_id() ? now() : null); // Mark the action time
            $leave_request->save();

            ObjectComment::create([            
                    'object_type' => 'leave_request',
                    'object_id' => $leave_request->id,
                    'user_id' => $user->id,
                    'comment' => $request->comment,
                ]);

            $created_user = User::where('id', '=', $leave_request->user_id)->first();
            $this->send_notification($leave_request, $created_user, 'mail.approval_notification', $leave_request->status->name);

            if($request->status_id === CacheHelper::approved_id())
            {
                $hr_user = User::where('email', '=', 'hr.officer@fia.edu.ph')->first();
                $this->send_notification($leave_request, $hr_user, 'mail.approval_notification', $leave_request->status->name);
            }

            $this->sync_google_sheet($leave_request);

            return back()->with('success', 'Leave request status updated.');
        } 
        else {
            // This is a standard edit of the request details
            if ($leave_request->approved_date && !$canEdit) {
                return back()->with('error', 'Actioned leave requests cannot be modified.');
            }

            $validated = $this->validateRequest($request, $leave_request->id);

            $validated['total_days'] = $this->calculateTotalDays(
                Carbon::parse($request->start_date),
                Carbon::parse($request->end_date)
            );

            $notify = false;

            if($user->admin === false)//Only run for non-admins
            {
                $validated['status_id'] = $this->should_reset_approval($validated, $leave_request);                

                if($leave_request->status_id <> $validated['status_id'])
                {
                    $department = Department::where('id', '=', $leave_request->department_id)->first();
                    $dept_staff_id = $department?->leave_approver_id ?? $department?->acting_head_id ?? $department->head_id;
                    $dept_user = User::where('staff_id', '=', $dept_staff_id)->first();
                    $validated['approver_id'] = $dept_user->id;
                    $validated['approved_date'] = null;
                    $notify = true;
                }
            }

            $leave_request->update($validated);

            if($notify === true)
                $this->set_approval($leave_request);

            $this->sync_google_sheet($leave_request);

            return back()->with('success', 'Leave request updated successfully.');
        }
    }

    private function should_reset_approval(Array $validated, ?LeaveRequest $leave_request)
    {
        $pass_id = CacheHelper::awaiting_id();
        if($leave_request === null) //New Purchase Order, Reapprove
        {
            return $pass_id;
        }
        else if((float)$leave_request->total_days !== (float)$validated['total_days']) //Mismatched Totals, Reapprove
        {
            return $pass_id;
        }
        else
        {
            if($leave_request->department_id <> $validated['department_id']
                || $leave_request->leave_type_id <> $validated['leave_type_id']
                || $leave_request->start_date <> $validated['start_date']
                || $leave_request->end_date <> $validated['end_date']
                || $leave_request->reason <> $validated['reason']) //Something Changed, Reapprove
            {
                return $pass_id;
            }

            //No changes
            return $leave_request->status_id;
        }
    }

    /**
     * Remove the specified leave request from storage (Permanent Delete).
     */
    public function destroy(LeaveRequest $leave_request)
    {
        // Logic check: only allow deletion of pending requests or by admins
        $user = CacheHelper::User();
        $canEdit = $user->admin ? true : $user->role->permissions['leave_type'] > 5;
        if ($leave_request->date_approved && !$canEdit) {
            return back()->with('error', 'You cannot delete a request that has already been processed.');
        }

        $this->delete_from_google_sheet($leave_request);

        $leave_request->delete();

        return back()->with('success', 'Leave request permanently removed.');
    }

    /**
     * Internal validation logic shared by store and update.
     */
    protected function validateRequest(Request $request, $id = null)
    {
        $data = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'reason' => 'nullable|string',
        ]);

        $data['start_date'] = Carbon::parse($data['start_date'], 'Asia/Manila')->setTimezone('UTC');
        $data['end_date'] = Carbon::parse($data['end_date'], 'Asia/Manila')->setTimezone('UTC');

        return $data;
    }

    private function set_approval(LeaveRequest $leave_request)
    {        
        $dept_user = User::where('id', '=', $leave_request->approver_id)->first();
        $create_user = User::where('id', '=', $leave_request->user_id)->first();
        $sql = 'insert into user_notifications (user_id, notification_id) select u.id, a.id FROM users u JOIN notifications a ON a.id = ? AND u.id IN (?,?)  
            WHERE NOT EXISTS(SELECT 1 FROM user_notifications u2 WHERE u2.user_id = u.id AND u2.notification_id = a.id)';        

        DB::insert($sql, [CacheHelper::approval_notification_id(), $dept_user->id, $create_user->id]);

        CacheHelper::Cache('userNotifications', true);

        $this->send_notification($leave_request, $dept_user, 'mail.approval_notification', 'for ' . $create_user->full_name);
    }

    /**
     * Logic to calculate leave duration as a decimal.
     */
    private function calculateTotalDays(Carbon $start, Carbon $end): float
    {
        $holidays = Holiday::whereBetween('holiday_date', [$start->toDateString(), $end->toDateString()])
            ->pluck('holiday_date')
            ->map(fn($date) => Carbon::parse($date)->format('Y-m-d'))
            ->toArray();

        $totalDays = 0.0;
        $period = CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->startOfDay());

        foreach ($period as $date) {
            // Skip Sundays and Holidays
            if ($date->isSunday() || in_array($date->format('Y-m-d'), $holidays)) {
                continue;
            }

            // Set hours based on the day of the week
            if ($date->isSaturday()) {
                $workStart = $date->copy()->setTime(7, 0); // 7:00 AM
                $workEnd = $date->copy()->setTime(16, 0);  // 4:00 PM
            } else {
                $workStart = $date->copy()->setTime(7, 30); // 7:30 AM
                $workEnd = $date->copy()->setTime(16, 30);  // 4:30 PM
            }
            
            // Calculate the overlap of the leave request with the working window
            $actualStart = $date->isSameDay($start) ? ($start->gt($workStart) ? $start : $workStart) : $workStart;
            $actualEnd = $date->isSameDay($end) ? ($end->lt($workEnd) ? $end : $workEnd) : $workEnd;

            if ($actualStart->lt($actualEnd)) {
                $minutes = $actualStart->diffInMinutes($actualEnd);
                $hours = $minutes / 60;
                
                // Assuming 8 hours of actual work per day (excluding lunch)
                // If your full day is actually 9 hours, change the / 8 to / 9.
                $dayDecimal = min($hours, 8) / 9;
                $totalDays += $dayDecimal;
            }
        }

        return (float) round($totalDays, 2);
    }

    private function send_notification(LeaveRequest $leave_request, User $user, String $markDown = 'mail.approval_notification', String $status = 'Approval')
    {
        $notification = new Notification();
        
        $notification->setEmail(CacheHelper::approval_notification_id(), 'Approvals', 'Leave Request ' . $status . ' #' . $leave_request->id . ': ' . $leave_request->leave_type->name . ' [' . $leave_request->formatted_start_date . '-' . $leave_request->formatted_end_date . ']', '', '', $leave_request->HTML(), $markDown, $leave_request);

        MailHelper::SendNotificationToUser($user, $notification);
    }

    private function sync_google_sheet(LeaveRequest $leave_request)
    {
        if($leave_request->approved_date === null)
            return;

        $google_api = CacheHelper::CacheObj('googleApi');
        if (!$google_api || !$google_api->is_valid()) {
            Log::error("Google Sheets Sync: Could not sync row for ID {$leave_request->id} - API Unavailable");
            return;
        }

        $spreadsheetId = $google_api->data_sheet_id;
        $sheetName = 'Leave'; // Using the name is safer than index '0' for ranges

        // 1. Prepare Data Row
        $timezone = CacheHelper::User()->timezone ?? 'Asia/Manila';
        $start = Carbon::parse($leave_request->start_date)->timezone($timezone);
        $end = Carbon::parse($leave_request->end_date)->timezone($timezone);
        $approved = $leave_request->approved_date 
            ? Carbon::parse($leave_request->approved_date)->timezone($timezone)->format('m/d/Y g:i A') 
            : '';

        $values = [
            $leave_request->id,                    // A: Request #
            $leave_request->user->full_name,       // B: Requestor
            $start->format('m/d/Y'),               // C: Start Date
            $start->format('g:i A'),               // D: Start Time
            $end->format('m/d/Y'),                 // E: End Date
            $end->format('g:i A'),                 // F: End Time
            $leave_request->leave_type->name,      // G: Leave Type
            $leave_request->approver->full_name ?? '', // H: Approver
            $approved                              // I: Approval Date
        ];

        // 2. Check if ID exists (Fetch Column A)
        $rangeA = "{$sheetName}!A:A";
        $existingData = $google_api->GET(GoogleApi::SHEETS, "{$spreadsheetId}/values/{$rangeA}");

        $rowIndex = -1;
        if (isset($existingData['values'])) {
            foreach ($existingData['values'] as $index => $row) {
                if (isset($row[0]) && $row[0] == $leave_request->id) {
                    $rowIndex = $index + 1; // Sheets is 1-indexed
                    break;
                }
            }
        }

        // 3. Construct the Request Object for the API
        $requestBody = new \stdClass();
        $requestBody->object = [
            'values' => [$values]
        ];

        if ($rowIndex > 0) {
            // UPDATE EXISTING ROW
            // Note: Your POST method uses Http::post. Google Update usually requires PUT.
            // We can use the 'values.update' endpoint which sometimes allows POST with Method Overriding, 
            // but here we'll assume we're targeting the specific range.
            $updateRange = "{$sheetName}!A{$rowIndex}:I{$rowIndex}";
            
            // Custom call since your POST method is hardcoded to POST
            $google_api->PUT(GoogleApi::SHEETS, "{$spreadsheetId}/values/{$updateRange}?valueInputOption=USER_ENTERED", $requestBody);
        } 
        else {
            // APPEND NEW ROW
            $appendRange = "{$sheetName}!A1";
            $google_api->POST(GoogleApi::SHEETS, "{$spreadsheetId}/values/{$appendRange}:append?valueInputOption=USER_ENTERED", $requestBody);
        }
    }

    private function delete_from_google_sheet(LeaveRequest $leave_request)
    {
        // If it wasn't approved, it likely wasn't synced (based on your logic)
        if($leave_request->approved_date === null)
            return;

        $google_api = CacheHelper::Cache('googleApi');
        if (!$google_api || !$google_api->is_valid()) {
            // Since this is likely called during a destroy method, we log rather than return back
            Log::error("Google Sheets Sync: Could not delete row for ID {$leave_request->id} - API Unavailable");
            return;
        }

        $spreadsheetId = $google_api->data_sheet_id;
        $sheetName = 'Leave'; 

        // 1. Find the Row Index (Search Column A)
        $rangeA = "{$sheetName}!A:A";
        $existingData = $google_api->GET($google_api::SHEETS, "{$spreadsheetId}/values/{$rangeA}");

        $rowIndex = -1;
        if (isset($existingData['values'])) {
            foreach ($existingData['values'] as $index => $row) {
                if (isset($row[0]) && $row[0] == $leave_request->id) {
                    $rowIndex = $index; // Keep it 0-indexed for the Delete request
                    break;
                }
            }
        }

        // 2. If found, send the delete request
        if ($rowIndex !== -1) {
            // We need the Sheet ID (the numeric gid), not just the name, for internal BatchUpdates
            // For your sheet, you mentioned the gid is '0'
            $sheetIdInt = 0; 

            $requestBody = new \stdClass();
            $requestBody->object = [
                'requests' => [
                    [
                        'deleteDimension' => [
                            'range' => [
                                'sheetId' => $sheetIdInt,
                                'dimension' => 'ROWS',
                                'startIndex' => $rowIndex,
                                'endIndex' => $rowIndex + 1
                            ]
                        ]
                    ]
                ]
            ];

            // The endpoint for batchUpdate is the spreadsheet itself, not a range
            $google_api->POST($google_api::SHEETS, "{$spreadsheetId}:batchUpdate", $requestBody);
        }
    }
}