<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealType extends Model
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
                    [
                        'name' => 'code',
                        'type' => 'text_input',
                        'label' => 'Code',
                        'default' => '',
                    ],
                ],
            ],
            [
                'inputs' => [
                    [
                        'name' => 'price',
                        'type' => 'number_input',
                        'label' => 'Price',
                        'step' => '0.01',
                        'default' => '',
                    ],
                    [
                        'name' => 'cost',
                        'type' => 'number_input',
                        'label' => 'Cost',
                        'step' => '0.01',
                        'default' => '',
                    ],
                ],
            ],
            
        ];
    }
}
