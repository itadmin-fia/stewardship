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

class SelectedMenuItemReportController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function show(Request $request, SelectedMenuItem $selected_menu_item)
    {
        $selected_menu_item->load('mealOrders.orderable', 'mealOrders.mealType');
        
        if($request->file_type == 'csv')
        {
            $selected_menu_item->createCSV();

            return response()->json([
                'href' => $selected_menu_item->createCSV()
            ], 200);
        }
    }
}

