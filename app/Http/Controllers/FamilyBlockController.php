<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\MealOrder;
use App\Models\MealType;
use App\Models\Menu;
use App\Models\SelectedMenuItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class FamilyBlockController extends Controller
{

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Family $family)
    {
        $page = session('currentPage');
        $family->update([
            'blocked_from_ordering' => true
        ]);
        
        return to_route('family.index', ['page' => $page]);
    }

    public function destroy(Request $request, Family $family)
    {
        $page = session('currentPage');
        $family->update([
            'blocked_from_ordering' => false
        ]);
        
        return to_route('family.index', ['page' => $page]);
    }
}
