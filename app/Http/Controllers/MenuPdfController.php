<?php

namespace App\Http\Controllers;

use App\Models\MealOrder;
use App\Models\MealType;
use App\Models\Menu;
use App\Models\MenuOrder;
use App\Models\SelectedMenuItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;
use PDF;

class MenuPdfController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function show(Request $request, Menu $menu)
    {
        $menu->load('selectedMenuItems.mealOrders.orderable', 'selectedMenuItems.mealOrders.mealType');
        
        $students = null;
        $staff = null;

        $user = Auth::user()->load('staff', 'guardian', 'student');

        if($user->guardian)
        {
            $students = $user->guardian->family?->students ?? [];
            $staff = $user->guardian->family?->staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]) ?? [];
        } 
        elseif($user->student)
        {
            $students = $user->student->family?->students ?? [];
            $staff = $user->student->family?->staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]) ?? [];
        }
        elseif($user->staff)
        {
            $students = $user->staff->family?->students ?? [];
            $staff = $user->staff->family?->staff?->load(['cateringCredits' => fn($q) => $q->where('menu_id', $menu->id)]) ?? [];
        }

        $menuOrder = MenuOrder::where('id', $request->menu_order_id)->with('mealOrders.mealType')->first();
        logger($this->setDays($menu, $menuOrder, $staff, $students));
        $pdf = PDF::loadView("pdfs.user-menu-calendar", [
            'menu' => $menu->load('cateringCompany:id,name,slug', 'selectedMenuItems:id,menu_id,menu_item_id,description,date', 'selectedMenuItems.menuItem:id,name,meat'),
            'days' => $this->setDays($menu, $menuOrder, $staff, $students),
            'startDate' => Carbon::parse($menu->starts_at)->format('M Y'),
        ])
        ->setPaper('a4', 'landscape')
        ->setOption('disable-javascript', true)
        ->setOption('no-stop-slow-scripts', true);

        return $pdf->stream();
    }
    
    protected function setDays($menu, $menu_order, $staff, $students) 
    {

        $currentDay = Carbon::parse($menu->starts_at);
        $endDay = Carbon::parse($menu->ends_at)->addDay();
        $currentRow = 0;
        $initialIndex = $menu->disable_weekends ? 1 : 0;

        $dayRows = [['days' => []]];
        
        for($i = $initialIndex; $i < $currentDay->dayOfWeek; $i++)
        {
            $dayRows[$currentRow]['days'][] = '';
        }

        while($currentDay->lessThan($endDay))
        {
            
            $item = $menu->selectedMenuItems->first(fn($smi) => $currentDay->format('Y-m-d') == Carbon::parse($smi->date)->format('Y-m-d'));
            if((in_array($currentDay->dayOfWeek, [1,2,3,4,5]) || !$menu->disable_weekends))
            {
                if($item) {
                    $dayRows[$currentRow]['days'][] = [
                        'date' => $currentDay->format('m/d/Y'),
                        'menu_item' => $item->menuItem,
                        'description' => $item->description,
                        'staff' => $staff->map(function($s) use($menu_order, $item) {
                            $mealOrder = $menu_order->mealOrders->first(fn($mo) => $mo->selected_menu_item_id == $item->id && $mo->orderable_type == 'App\\Models\\Staff' && $mo->orderable_id == $s->id);
                            return [
                                'name' => "{$s->first_name}",
                                // 'credits' => $s->cateringCredits?.reduce((credits, c) => credits += c.credits,0) ?? 0,
                                'id' => $s->id,
                                'selected_menu_item_id' => $item->id,
                                'meal_order_id' => $mealOrder?->id ?? null,
                                'meal_type' => $mealOrder?->mealType?->name ?? '',
                                // 'meal_type_price' => $mealOrder?->mealType?->price ?? null,
                            ];
                        }),
                        'students' => $students->map(function($s) use($menu_order, $item) {
                            $mealOrder = $menu_order->mealOrders->first(fn($mo) => $mo->selected_menu_item_id == $item->id && $mo->orderable_type == 'App\\Models\\Student' && $mo->orderable_id == $s->id);
                            return [
                                'name' => "{$s->first_name}",
                                // 'credits' => $s->cateringCredits?.reduce((credits, c) => credits += c.credits,0) ?? 0,
                                'id' => $s->id,
                                'selected_menu_item_id' => $item->id,
                                'meal_order_id' => $mealOrder?->id ?? null,
                                'meal_type' => $mealOrder?->mealType?->name ?? '',
                                // 'meal_type_price' => $mealOrder?->mealType?->price ?? null,
                            ];
                        }),
                    ];
                    
                } else {
                    $dayRows[$currentRow]['days'][] = '';
                }
            }
                
            if($currentDay->dayOfWeek == 6)
            {
                $currentRow++;
                $dayRows[] = ['days' => []];
            }

            $currentDay->addDay();
        }

        return $dayRows;
    }
}


