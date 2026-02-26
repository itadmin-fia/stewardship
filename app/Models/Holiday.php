<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Holiday extends Model
{
    protected $fillable = [
        'name', 
        'holiday_date', 
        'is_non_working',
        'is_working',
        'is_recurring'
    ];

    /**
     * Ensure the holiday_date is treated as a Carbon instance
     * and is_recurring is treated as a boolean.
     */
    protected $casts = [
        'holiday_date' => 'date:Y-m-d',
        'is_non_working' => 'boolean',
        'is_working' => 'boolean',
        'is_recurring' => 'boolean',
    ];

    /**
     * Define the form structure for the dynamic Inertia form components.
     */
    public static function formInputGroups(): array
    {
        return 
        [
            [
                'group_label' => 'Holiday Details',
                'inputs' => [
                    [
                        'name' => 'name',
                        'label' => 'Holiday Name',
                        'type' => 'text',
                        'placeholder' => 'e.g., Christmas Day',
                        'required' => true,
                        'tooltip' => 'The name to show on the calendar when displaying this holiday.'
                    ],
                    [
                        'name' => 'holiday_date',
                        'label' => 'Date',
                        'type' => 'date',
                        'required' => true,
                        'tooltip' => 'The date that this holiday occurs on.'
                    ]
                ]
            ],
            [
                'group_label' => 'Rules & Requirements',
                'style' => 'framed',
                'inputs' => [
                    [
                        'name' => 'is_non_working',
                        'label' => 'Special Non Working?',
                        'type' => 'checkbox',
                        'tooltip' => 'This holiday is a special non-working holiday, requiring extra pay if worked.',
                    ],
                    [
                        'name' => 'is_working',
                        'label' => 'Special Working?',
                        'type' => 'checkbox',
                        'tooltip' => 'This holiday is a working holiday.',
                    ],
                    [
                        'name' => 'is_recurring',
                        'label' => 'Recurring Holiday?',
                        'type' => 'checkbox',
                        'tooltip' => 'This holiday will be recognized every year on this date.',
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