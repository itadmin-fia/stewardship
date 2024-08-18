<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SelectedMenuItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'finalized' => 'boolean',
        ];
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function mealOrders(): HasMany
    {
        return $this->hasMany(MealOrder::class);
    }

    public function createCSV()
    {
        File::ensureDirectoryExists(storage_path("app/public/reports"));
        Storage::disk('public')->delete("/reports/selected_menu_item_{$this->id}.csv");

        $reportFilePath = "app/public/reports/selected_menu_item_{$this->id}.csv";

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
        foreach ($this->mealOrders->filter(fn($mo) => $mo->supplied) as $order) 
        {
            $data = [
                ++$index,
                $order->orderable->first_name,
                $order->orderable->last_name,
                $order->family?->code ?? '',
                $order->mealType->name,
                ($order->mealType->price / 100),
                $this->date->shiftTimezone('Asia/Manila')->format('m/d/Y')
            ];

            fputcsv($file, $data);
        }

        fclose($file);

        return url("storage/reports/selected_menu_item_{$this->id}.csv");
    }

    public function groupedMealTypes()
    {
        return $this->mealOrders->reduce(function($carry, $order) {
            if(!array_key_exists(str_replace(' ', '_', $order->mealType->name), $carry))
            {
                $carry[str_replace(' ', '_', $order->mealType->name)] = 0;
            }
            $carry[str_replace(' ', '_', $order->mealType->name)]++;
            return $carry;
        }, []);
    }
}
