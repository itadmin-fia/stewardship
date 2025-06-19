<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function formInputGroups()
    {
        return [
            [
                'inputs' => [
                    [
                        'name' => 'department_id',
                        'type' => 'object_select',
                        'label' => 'Department',
                        'items' => 'departments',
                        'item_label' => ['name'],
                        'item_value' => 'id',
                        'show_null_option' => true,
                        'default' => '',    
                    ],
                    [
                        'name' => 'date',
                        'type' => 'date_select',
                        'label' => 'Date',
                        'readonly' => 'true',
                    ]
                ],
            ],
            [
                'inputs' => [
                    [
                        'name' => 'description',
                        'type' => 'text_input',
                        'label' => 'Project Description',
                        'default' => '',
                    ],
                ],
            ],
            [
                'inputs' => [
                    [
                        'name' => 'supplier',
                        'type' => 'text_input',
                        'label' => 'Supplier',
                        'default' => '',
                    ],
                ],
            ]            
        ];
    }

    protected $fillable = [
        'department_id',
        'description',
        'date',
        'supplier',
    ];

    protected $casts = [
        'date' => 'datetime:m/d/Y',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }
}