<?php

namespace App\Http\Controllers;

use App\Helpers\CacheHelper;
use App\Models\Department;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class DepartmentStaffController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Department::class, 'department');
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Department $department)
    {   
        $request->validate([
            'first_name' => 'required_if_accepted:new_staff',
            'last_name' => 'required_if_accepted:new_staff',
            'category_id' => 'required_if_accepted:new_staff',
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
        ]);

        $staff = null;

        if($request->new_staff)
        {
            $staff = Staff::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'category_id' => $request->category_id,
                'meal_type_id' => $request->meal_type_id,
                'disabled_meats' => $request->disabled_meats,
            ]);
    
            if($request->user)
            {
                $user = User::create([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'password' => User::generateHashedPassword($request->password),
                    'staff_id' => $staff->id,
                ]);
    
                $user->notifications()->sync($request->notifications);
            }
        }
        elseif($request->staff_id)
        {
            $staff = Staff::find($request->staff_id);
        }

        if(!$department->staff->contains($staff->id))
        {
            $department->staff()->attach($staff->id);
        }

        CacheHelper::Cache('deptUsers', true);
        
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Department $department, Staff $staff)
    {
        $department->staff()->detach($staff->id);

        CacheHelper::Cache('deptUsers', true);
        
        return to_route('department.show', $department);
    }
}
