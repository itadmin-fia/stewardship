<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Holiday extends Model
{
    protected $fillable = [
        'name', 
        'holiday_date', 
        'is_recurring'
    ];

    /**
     * Ensure the holiday_date is treated as a Carbon instance
     * and is_recurring is treated as a boolean.
     */
    protected $casts = [
        'holiday_date' => 'date:Y-m-d',
        'is_recurring' => 'boolean',
    ];

    /**
     * Define the form structure for the dynamic Inertia form components.
     */
    public static function formInputGroups(): array
    {
        return [
            [
                'group_label' => 'Holiday Details',
                'inputs' => [
                    [
                        'name' => 'name',
                        'label' => 'Holiday Name',
                        'type' => 'text',
                        'placeholder' => 'e.g., Christmas Day',
                        'required' => true,
                        'column_span' => 2, // Assuming a 12-column grid
                    ],
                    [
                        'name' => 'holiday_date',
                        'label' => 'Date',
                        'type' => 'date',
                        'required' => true,
                        'column_span' => 1,
                    ],
                    [
                        'name' => 'is_recurring',
                        'label' => 'Recurring Holiday?',
                        'type' => 'checkbox',
                        'help_text' => 'If checked, this holiday will be recognized every year on this date.',
                        'column_span' => 1,
                    ],
                ],
            ],
        ];
    }

    /**
     * Scope a query to only include holidays within a specific date range.
     * Useful for the Leave Calculation Service.
     */
    public function scopeBetweenDates(Builder $query, $startDate, $endDate): Builder
    {
        return $query->whereBetween('holiday_date', [$startDate, $endDate]);
    }
}