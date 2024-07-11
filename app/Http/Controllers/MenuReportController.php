<?php

namespace App\Http\Controllers;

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

class MenuReportController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function show(Request $request, Menu $menu)
    {
        $menu->load('selectedMenuItems.mealOrders.orderable', 'selectedMenuItems.mealOrders.mealType');
        
        if($request->file_type == 'csv')
        {
            $menu->createCSV();

            return response()->json([
                'href' => $menu->createCSV()
            ], 200);
        }
    }
}

