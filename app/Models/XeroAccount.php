<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class XeroAccount extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'options' => 'array',
        ];
    }

    const TYPES = ['Inventory', 'Fixed Asset', 'Expense']; 
    const TAXCODES = ['Tax Exempt (0%)','Tax on Purchases (0%)'];

    public static function formInputGroups()
    {
        return [
            [
                'inputs' => [
                    [
                        'name' => 'code',
                        'type' => 'text_input',
                        'label' => 'Code',
                        'default' => '1500000000',
                    ],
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
                        'name' => 'type',
                        'type' => 'select',
                        'label' => 'Type',
                        'items' => 'types',
                        'show_null_option' => false,
                        'default' => 'Inventory',    
                    ],
                    [
                        'name' => 'tax_code',
                        'type' => 'select',
                        'label' => 'Tax Code',
                        'items' => 'taxcodes',
                        'show_null_option' => false,
                        'default' => 'Tax Exempt (0%)',    
                    ],
                ]
            ],
        ];
    }
}
