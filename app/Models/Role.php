<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    const PERMISSIONS = [
        'student',
        'staff',
        'categories',
        'caterer',
        'catering_company',
        'family',
        'menu_item',
        'menu',
        'role',
        'user',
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
