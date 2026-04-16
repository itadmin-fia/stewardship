<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Department extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function formInputGroups()
    {
        return [
            [
                'inputs' => [
                    [
                        'name' => 'name',
                        'type' => 'text_input',
                        'label' => 'Name',
                        'default' => '',
                    ],
                ],
            ],
            [
                'inputs' => [
                    [
                        'name' => 'sub_department_id',
                        'type' => 'object_select',
                        'label' => 'Sub Department Of',
                        'items' => 'departments',
                        'item_label' => 'name',
                        'item_value' => 'id',
                        'show_null_option' => true,
                        'default' => '',    
                    ],
                    [
                        'name' => 'head_id',
                        'type' => 'object_select',
                        'label' => 'Head of Department',
                        'items' => 'staff',
                        'item_label' => ['first_name', 'last_name'],
                        'item_value' => 'id',
                        'show_null_option' => true,
                        'default' => '',
    
                    ],
                    [
                        'name' => 'acting_head_id',
                        'type' => 'object_select',
                        'label' => 'Acting Head of Department',
                        'items' => 'staff',
                        'item_label' => ['first_name', 'last_name'],
                        'item_value' => 'id',
                        'show_null_option' => true,
                        'default' => '',
    
                    ],
                    [
                        'name' => 'leave_approver_id',
                        'type' => 'object_select',
                        'label' => 'Leave Approver',
                        'items' => 'staff',
                        'item_label' => ['first_name', 'last_name'],
                        'item_value' => 'id',
                        'show_null_option' => true,
                        'default' => '',    
                    ],
                ],
            ]            
        ];
    }

    public function headOfDepartment(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'head_id', 'id');
    }

    public function actingHeadOfDepartment(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'acting_head_id', 'id');
    }

    public function leaveApproverForDepartment(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'leave_approver_id', 'id');
    }

    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(Staff::class, 'department_staff', 'department_id', 'staff_id');
    }

    public function subDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'sub_department_id', 'id');
    }
}
