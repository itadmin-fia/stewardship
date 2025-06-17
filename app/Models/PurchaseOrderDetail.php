<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrderDetail extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function priority(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public static function formInputGroups()
    {
        return [
            [
                'inputs' => [
                    [
                        'name' => 'qty',
                        'type' => 'number_input',
                        'label' => 'Qty',
                        'default' => '0',    
                    ],
                    [
                        'name' => 'item_description',
                        'type' => 'text_input',
                        'label' => 'Item Description',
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
        ];
    }

    protected $fillable = [
        'qty',
        'item_description',
        'amount',
        'date_required',
        'priority_id',
        'account',
        'status_id',
    ];

    protected $casts = [
        'date' => 'datetime:m/d/Y',
    ];

    protected $table = 'staff';
}