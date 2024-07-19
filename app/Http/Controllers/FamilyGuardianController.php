<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class FamilyGuardianController extends Controller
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
            'first_name' => 'required_if_accepted:new_guardian',
            'last_name' => 'required_if_accepted:new_guardian',
            'relationship' => 'required_if_accepted:new_guardian',
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
        ]);

        if($request->new_guardian)
        {
            $guardian = Guardian::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'family_id' => $family->id,
                'relationship' => $request->relationship,
            ]);
    
            if($request->user)
            {
                $user = User::create([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'password' => User::generateHashedPassword($request->password),
                    'guardian_id' => $guardian->id,
                    'family_id' => $family->id,
                ]);
    
                $user->notifications()->sync($request->notifications);
            }
        }
        elseif($request->guardian_id)
        {
            $guardian = Guardian::find($request->guardian_id);
            $guardian->update(['family_id' => $family->id]);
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
    public function destroy(Request $request, Family $family, Guardian $guardian)
    {
        $guardian->update(['family_id' => null]);
        
        return to_route('family.show', $family);
    }
}
