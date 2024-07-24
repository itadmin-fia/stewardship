<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class FamilyStaffController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Family::class, 'family');
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Family $family)
    {   
        $request->validate([
            'first_name' => 'required_if_accepted:new_staff',
            'last_name' => 'required_if_accepted:new_staff',
            'category_id' => 'required_if_accepted:new_staff',
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
        ]);

        if($request->new_staff)
        {
            $staff = Staff::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'category_id' => $request->category_id,
                'meal_type_id' => $request->meal_type_id,
                'disabled_meats' => $request->disabled_meats,
                'family_id' => $family->id,
            ]);
    
            if($request->user)
            {
                $user = User::create([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'password' => User::generateHashedPassword($request->password),
                    'staff_id' => $staff->id,
                    'family_id' => $family->id,
                ]);
    
                $user->notifications()->sync($request->notifications);
            }
        }
        elseif($request->staff_id)
        {
            $staff = Staff::find($request->staff_id);
            $staff->update(['family_id' => $family->id]);
        }
        return back();
        // return to_route('family.show', $family);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Family $family)
    {
        // $request->validate([
        //     'name' => [
        //         'required',
        //         'string',
        //         'max:255',
        //         Rule::unique('families')->ignore($family->id),
        //     ],
        // ]);
        
        // $family->update([
        //     'name' => $request->name,
        // ]);

        // return to_route('family.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Family $family, Staff $staff)
    {
        $staff->update(['family_id' => null]);
        
        return to_route('family.show', $family);
    }
}
