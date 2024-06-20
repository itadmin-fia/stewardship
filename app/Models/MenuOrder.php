<?php

namespace App\Models;

use App\Traits\HasFamily;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class MenuOrder extends Model
{
    use HasFactory, HasFamily;

    protected $guarded = [];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function mealOrders(): HasMany
    {
        return $this->hasMany(MealOrder::class);
    }

    public function updateSelectedMealOrders($meal_orders)
    {
        $selectedMealOrderIds = $this->mealOrders->pluck('id')->toArray();
        
        foreach ($meal_orders as $meal_order) 
        {
            if($mealOrder = $this->mealOrders->first(fn($item) => $item->id == $meal_order['meal_order_id']))
            {
                if($meal_order['meal_type_id'])
                {
                    $mealOrder->update([
                        'meal_type_id' => $meal_order['meal_type_id'],
                    ]);
    
                    array_splice($selectedMealOrderIds, array_search($mealOrder->id, $selectedMealOrderIds), 1);
                }
            }
            else 
            {
                $this->mealOrders()->create([
                    'selected_menu_item_id' => $meal_order['selected_menu_item_id'],
                    'family_id' => Auth::user()->family_id,
                    'meal_type_id' => $meal_order['meal_type_id'],
                    'orderable_id' => $meal_order['orderable_id'],
                    'orderable_type' => "App\\Models\\" . $meal_order['orderable_type'],
                    'supplied' => false,
                ]);
            }
        }

        MealOrder::whereIn('id', $selectedMealOrderIds)->delete();
    }
}
