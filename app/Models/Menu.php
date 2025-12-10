<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'restrict_order_changes' => 'boolean',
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

    public function createCSV()
    {
        File::ensureDirectoryExists(storage_path("app/public/reports"));
        Storage::disk('public')->delete("/reports/menu_{$this->id}.csv");

        $reportFilePath = "app/public/reports/menu_{$this->id}.csv";

        $path = storage_path($reportFilePath);
        
        $file = fopen($path, 'w+');

        fputcsv($file, [
            'Number',
            'First name',
            'Last name',
            'Family code',
            'Meal Type',
            'Price',
            'Date',
        ]);
        $index = 0;
        foreach ($this->selectedMenuItems->filter(fn($s) => $s->finalized) as $selectedMenuItem) {
            foreach ($selectedMenuItem->mealOrders as $order) 
            {
                try
                {
                    $data = [
                        ++$index,
                        $order->orderable->first_name,
                        $order->orderable->last_name,
                        $order->family?->code ?? '',
                        $order->mealType->name,
                        ($order->mealType->price / 100),
                        $selectedMenuItem->date->shiftTimezone('Asia/Manila')->format('m/d/Y')
                    ];

                    fputcsv($file, $data);
                }
                catch(Exception $ex)
                {
                    $kaboom = $ex;
                }
            }
        }

        fclose($file);

        return url("storage/reports/menu_{$this->id}.csv");
    }

}
