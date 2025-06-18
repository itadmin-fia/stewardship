<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'options' => 'array',
        ];
    }

    const TYPES = ['staff', 'student', 'priority', 'status']; 

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }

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
                        'name' => 'type',
                        'type' => 'select',
                        'label' => 'Category Type',
                        'items' => 'types',
                        'show_null_option' => true,
                        'default' => '',
    
                    ],
                ]
            ],
        ];
    }
}
