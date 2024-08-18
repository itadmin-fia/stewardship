<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function formInputGroups()
    {
        return [
            [
                'inputs' => [
                    [
                        'name' => 'first_name',
                        'type' => 'text_input',
                        'label' => 'First Name',
                        'default' => '',
                    ],
                    [
                        'name' => 'last_name',
                        'type' => 'text_input',
                        'label' => 'last Name',
                        'default' => '',
                    ],
                ],
            ],
        ];
    }
}
