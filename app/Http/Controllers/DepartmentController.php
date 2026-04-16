<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CateringCompany;
use App\Models\Department;
use App\Models\MealType;
use App\Models\MenuItem;
use App\Models\Notification;
use App\Models\Staff;
use App\Helpers\CacheHelper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;


class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Department::class, 'department');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'name');
        $sort_direction = $request->input('sort_direction', 'asc');
        if($sort == 'acting_head_of_department')
            $sort = 'acting_head.first_name';
        if($sort == 'head_of_department')
            $sort = 'head.first_name';
        if($sort == 'leave_approver_for_department')
            $sort = 'approver.first_name';
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);
        
        $departments = Department::leftJoin('staff as head', 'departments.head_id', 'head.id')
            ->leftJoin('staff as acting_head','departments.acting_head_id', 'acting_head.id')
            ->leftJoin('staff as approver','departments.leave_approver_id', 'approver.id')
            ->leftJoin('departments as sub_dept', 'departments.sub_department_id', 'sub_dept.id')
            ->when($request->filled('name'), fn($q) => $q->where('name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('sub_department'), fn($q) => $q->where('sub_dept.name', 'LIKE', '%' . $request->sub_department . '%'))
            ->when($request->filled('head_of_department'), fn($q) => $q->where(fn($q) => $q->where('head.first_name', 'LIKE', '%' . $request->head_of_department . '%')->orWhere('head.last_name', 'LIKE', '%' . $request->head_of_department . '%')))
            ->when($request->filled('acting_head_of_department'), fn($q) => $q->where(fn($q) => $q->where('acting_head.first_name', 'LIKE', '%' . $request->acting_head_of_department . '%')->orWhere('acting_head.last_name', 'LIKE', '%' . $request->acting_head_of_department . '%')))
            ->when($request->filled('leave_approver_for_department'), fn($q) => $q->where(fn($q) => $q->where('approver.first_name', 'LIKE', '%' . $request->leave_approver_for_department . '%')->orWhere('approver.last_name', 'LIKE', '%' . $request->leave_approver_for_department . '%')))
            ->select('departments.id', 'departments.name', 'departments.head_id', 'departments.acting_head_id', 'departments.leave_approver_id', 'departments.sub_department_id')
            ->withCount('staff')
            ->with('subDepartment:id,name')
            ->with('headOfDepartment:id,first_name,last_name')
            ->with('actingHeadOfDepartment:id,first_name,last_name')
            ->with('leaveApproverForDepartment:id,first_name,last_name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        return Inertia::render('Department/Index', [
            'departments' => $departments,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Form/Create', [
            'form_input_groups' => Department::formInputGroups(),
            'record_type' => 'Department',
            'submit_route' => route('department.store'),
            'cancel_route' => route('department.index'),
            'form_data' => [
                'staff' => Staff::select('id', 'first_name', 'last_name')->orderBy('last_name')->orderBy('first_name')->get(),
                'departments' => Department::select('id', 'name')->orderBy('name')->get()
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Departments',
                    'href' => route('department.index')
                ]
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $department = Department::create([
            'name' => $request->name,
            'head_id' => $request->head_id,
            'acting_head_id' => $request->acting_head_id,
            'leave_approver_id' => $request->leave_approver_id,
            'sub_department_id' => $request->sub_department_id,
        ]);

        CacheHelper::Cache('departments', false, $department);        
        
        return to_route('department.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        return Inertia::render('Department/Show', [
            'department' => $department->load('staff:id,first_name,last_name')
                ->load('subDepartment:id,name')
                ->load('headOfDepartment:id,first_name,last_name')
                ->load('actingHeadOfDepartment:id,first_name,last_name')
                ->load('leaveApproverForDepartment:id,first_name,last_name'),
            'categories' => fn() => Category::where('type', 'staff')->select('id', 'type', 'name', 'code')->get(),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'notifications' => Notification::select('id', 'name')->orderBy('name', 'asc')->get(),
            'meat_types' => MenuItem::MEAT_TYPES,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {   
        return Inertia::render('Form/Edit', [
            'item' => $department,
            'form_input_groups' => Department::formInputGroups(),
            'record_type' => 'Deparment',
            'submit_route' => route('department.update', $department->id),
            'cancel_route' => route('department.index'),
            'form_data' => [
                'staff' => Staff::select('staff.id', 'staff.first_name', 'staff.last_name')
                    ->join('users', 'users.staff_id', 'staff.id')->orderBy('staff.last_name')->orderBy('staff.first_name')->get(),
                'departments' => Department::select('id', 'name')->where('departments.id', '<>', $department->id)->orderBy('name')->get()
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Administration',
                    'href' => ''
                ],
                [
                    'label' => 'Deparments',
                    'href' => route('department.index')
                ],
                [
                    'label' => $department->name,
                    'href' => route('department.show', $department->id)
                ],
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $department->update([
            'name' => $request->name,
            'head_id' => $request->head_id,
            'acting_head_id' => $request->acting_head_id,
            'leave_approver_id' => $request->leave_approver_id,
            'sub_department_id' => $request->sub_department_id,
        ]);

        CacheHelper::Cache('departments', false, $department);

        return to_route('department.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Department $department)
    {       
        $department->delete();

        CacheHelper::Cache('departments', true);

        session()->flash('success', "Department was deleted");

        return to_route('department.index');
    }
}
