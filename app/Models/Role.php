<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    const PERMISSIONS = [
        'authentication' => [
            'role',
            'user',
        ],
        'catering' => [
            'meal_type',
            'meal_order',
            'menu_item',
            'menu',
            'menu_order',
            'caterer',
            'catering_company',
        ],
        'people' => [
            'student',
            'staff',            
            'family',
            'guardian',
            'guest',
        ],
        'leave_requests' => [
            'holiday',
            'leave_type',
            'leave_request',
        ],
        'administration' => [
            'department',
            'xero_account',
            'category',
            'google_services',
        ],
        'purchase_orders' => [
            'purchase_order'
        ],
        'general' => [
            'comments',
            'attachments'
        ]
    ];

    protected $guarded = [];

    protected $casts = [
        'permissions' => 'array',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function addPermissions(Array $newPermissions = [])
    {

        $currentPermissions = $this->permissions ?? [];
        
        foreach ($newPermissions as $permissionName => $permissionValue) 
        {
            $currentPermissions[$permissionName] = $permissionValue;
        }

        $this->update([
            'permissions' => $currentPermissions
        ]);
    }
}
