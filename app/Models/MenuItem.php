<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    const MEAT_TYPES = ['beef', 'chicken', 'fish', 'pork']; 

    public function cateringCompany(): BelongsTo
    {
        return $this->belongsTo(CateringCompany::class);
    }

    public static function formInputGroups()
    {
        return [
            [

                'inputs' => [
                    [
                        'name' => 'catering_company_id',
                        'type' => 'object_select',
                        'label' => 'Catering Company',
                        'items' => 'catering_companies',
                        'show_null_option' => true,
                        'item_label' => 'name',
                        'item_value' => 'id',
                        'default' => '',
                    ],
                    [
                        'name' => 'meat',
                        'type' => 'select',
                        'label' => 'Meat Type',
                        'items' => 'meat_types',
                        'show_null_option' => true,
                        'default' => '',
                    ],
                ]
            ],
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
                        'name' => 'description',
                        'type' => 'text_input',
                        'label' => 'Description',
                        'default' => '',
                    ],
                ],
            ],
            
        ];
    }
}
