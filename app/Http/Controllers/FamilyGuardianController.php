<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Guardian;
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
        if($request->guardian_id)
        {
            $guardian = Guardian::find($request->guardian_id);
            $guardian->update(['family_id' => $family->id]);
        }
        
        
        return to_route('family.show', $family);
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
