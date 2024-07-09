<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }

    public function cateringCompany(): BelongsTo
    {
        return $this->belongsTo(CateringCompany::class);
    }

    public function selectedMenuItems(): HasMany
    {
        return $this->hasMany(SelectedMenuItem::class);
    }

    public function selectMenuItems($menu_items)
    {
        foreach ($menu_items as $menu_item) 
        {
            $this->selectedMenuItems()->create([
                'date' => $menu_item['date'],
                'menu_item_id' => $menu_item['menu_item_id'],
                'description' => $menu_item['description'],
            ]);
        }
    }

    public function updateSelectedMenuItems($menu_items)
    {
        $selectedMenuItemIds = $this->selectedMenuItems->pluck('id')->toArray();
        
        foreach ($menu_items as $menu_item) 
        {
            if($selectedMenuItem = $this->selectedMenuItems->first(fn($item) => $item->date->format('Y-m-d') == $menu_item['date']))
            {
                $selectedMenuItem->update([
                    'menu_item_id' => $menu_item['menu_item_id'],
                    'description' => $menu_item['description'],
                ]);

                array_splice($selectedMenuItemIds, array_search($selectedMenuItem->id, $selectedMenuItemIds), 1);
            }
            else 
            {
                $this->selectedMenuItems()->create([
                    'date' => $menu_item['date'],
                    'menu_item_id' => $menu_item['menu_item_id'],
                    'description' => $menu_item['description'],
                ]);
            }
        }

        SelectedMenuItem::whereIn('id', $selectedMenuItemIds)->delete();
    }

}
