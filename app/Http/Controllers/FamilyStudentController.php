<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class FamilyStudentController extends Controller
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
            'first_name' => 'required_if_accepted:new_student',
            'last_name' => 'required_if_accepted:new_student',
            'category_id' => 'required_if_accepted:new_student',
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
            'student_number' => 'nullable|string|max:255|unique:'.Student::class,
        ]);

        if($request->new_student)
        {
            $student = Student::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'category_id' => $request->category_id,
                'meal_type_id' => $request->meal_type_id,
                'disabled_meats' => $request->disabled_meats,
                'student_number' => $request->student_number,
                'family_id' => $family->id,
            ]);
    
            if($request->user)
            {
                $user = User::create([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'password' => User::generateHashedPassword($request->password),
                    'student_id' => $student->id,
                    'family_id' => $family->id,
                ]);
    
                $user->notifications()->sync($request->notifications);
            }
        }
        elseif($request->student_id)
        {
            $student = Student::find($request->student_id);
            $student->update(['family_id' => $family->id]);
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
    public function destroy(Request $request, Family $family, Student $student)
    {
        $student->update(['family_id' => null]);
        
        return to_route('family.show', $family);
    }
}
