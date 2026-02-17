<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveType extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'requires_attachment',
        'is_paid',
        'allow_negative_balance',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'requires_attachment' => 'boolean',
        'is_paid' => 'boolean',
        'allow_negative_balance' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the input groups for form generation.
     * Following your internal pattern for dynamic form rendering.
     */
    public static function formInputGroups()
    {
        return [
            [
                'group_label' => 'General Information',
                'inputs' => [
                    ['name' => 'name', 'label' => 'Leave Type Name', 'type' => 'text', 'required' => true],
                ],
            ],
            [
                'group_label' => 'Rules & Requirements',
                'inputs' => [
                    ['name' => 'requires_attachment', 'label' => 'Requires Attachment (Medical Certificate)', 'type' => 'checkbox'],
                    ['name' => 'is_paid', 'label' => 'Is Paid Leave', 'type' => 'checkbox'],
                    ['name' => 'allow_negative_balance', 'label' => 'Allow Negative Balance', 'type' => 'checkbox'],
                ],
            ],
        ];
    }
}