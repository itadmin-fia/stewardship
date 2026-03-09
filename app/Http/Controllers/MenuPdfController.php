<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $endDay = Carbon::parse($menu->ends_at); // Removed addDay() to use <= in while
        $currentRow = 0;
        
        // If weekends are disabled, we treat Monday (1) as the start, otherwise Sunday (0)
        $weekStartColumn = $menu->disable_weekends ? 1 : 0;
        $weekEndColumn = $menu->disable_weekends ? 5 : 6;

        $dayRows = [['days' => []]];
        
        // 1. Initial Padding
        // If current day is a Sunday(0) but we start at Monday(1), this loop handles it.
        for($i = $weekStartColumn; $i < $currentDay->dayOfWeek; $i++)
        {
            $dayRows[$currentRow]['days'][] = '';
        }

        // 2. Main Loop
        while($currentDay->lessThanOrEqualTo($endDay))
        {
            $isWeekend = in_array($currentDay->dayOfWeek, [0, 6]);
            
            // Only process if it's a weekday OR weekends are enabled
            if (!$isWeekend || !$menu->disable_weekends) {
                
                $item = $menu->selectedMenuItems->first(fn($smi) => 
                    $currentDay->isSameDay(Carbon::parse($smi->date))
                );

                if($item) {
                    $dayRows[$currentRow]['days'][] = [
                        'date' => $currentDay->format('m/d/Y'),
                        'menu_item' => $item->menuItem,
                        'description' => $item->description,
                        'staff' => $this->mapParticipants($staff, $menu_order, $item, 'App\\Models\\Staff'),
                        'students' => $this->mapParticipants($students, $menu_order, $item, 'App\\Models\\Student'),
                    ];
                } else {
                    $dayRows[$currentRow]['days'][] = '';
                }
            }

            // 3. Row Break Logic
            // Break row if it's the end of the defined week (Friday or Saturday)
            if($currentDay->dayOfWeek == $weekEndColumn)
            {
                // Only add a new row if there are more days left to process
                if ($currentDay->lessThan($endDay)) {
                    $currentRow++;
                    $dayRows[$currentRow] = ['days' => []];
                }
            }

            $currentDay->addDay();
        }

        return $dayRows;
    }

    /**
     * Helper to keep the main logic clean
     */
    private function mapParticipants($participants, $menu_order, $item, $type) {
        return $participants->map(function($p) use($menu_order, $item, $type) {
            $mealOrder = $menu_order->mealOrders->first(fn($mo) => 
                $mo->selected_menu_item_id == $item->id && 
                $mo->orderable_type == $type && 
                $mo->orderable_id == $p->id
            );
            return [
                'name' => $p->first_name,
                'id' => $p->id,
                'selected_menu_item_id' => $item->id,
                'meal_order_id' => $mealOrder?->id ?? null,
                'meal_type' => $mealOrder?->mealType?->name ?? '',
            ];
        });
    }
}


