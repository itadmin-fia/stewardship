<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    protected $fillable = [
        'user_id', 
        'leave_type_id', 
        'department_id',
        'start_date', 
        'end_date', 
        'total_days', // Now essential for storing decimal values like 0.5 or 0.125
        'reason', 
        'attachment_path', 
        'status_id', 
        'approver_id', 
        'approved_date'
    ];

    protected $casts = [
        // Changed to datetime to capture the time component
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'approved_date' => 'datetime',
        'total_days' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'status_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Define the dynamic form structure.
     */
    public static function formInputGroups(): array
    {
        return [
            [
                'group_label' => 'Period & Type',
                'inputs' => [
                    [
                        'name' => 'leave_type_id',
                        'label' => 'Leave Type',
                        'type' => 'select',
                        'required' => true,
                    ],
                    [
                        'name' => 'start_date',
                        'label' => 'Start Date & Time',
                        'type' => 'datetime-local', // Allows selection of specific time
                        'required' => true,
                    ],
                    [
                        'name' => 'end_date',
                        'label' => 'End Date & Time',
                        'type' => 'datetime-local',
                        'required' => true,
                    ],
                ],
            ],
            [
                'group_label' => 'Additional Information',
                'inputs' => [
                    [
                        'name' => 'reason',
                        'label' => 'Reason',
                        'type' => 'textarea',
                        'required' => false,
                    ],
                    [
                        'name' => 'attachment_path',
                        'label' => 'Attachment',
                        'type' => 'file',
                        'required' => false,
                    ],
                ],
            ],
        ];
    }
}