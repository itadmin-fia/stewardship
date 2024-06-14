<?php

namespace App\Policies;

use App\Models\CateringCompany;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CateringCompanyPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->admin) {
            return true;
        }
    
        return false;
    }
    
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return ($user->role->permissions['catering_company'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CateringCompany $catering_company): bool
    {
        return ($user->role->permissions['catering_company'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return ($user->role->permissions['catering_company'] ?? 0) >= 3;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CateringCompany $catering_company): bool
    {
        return ($user->role->permissions['catering_company'] ?? 0) >= 2;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CateringCompany $catering_company): bool
    {
        return ($user->role->permissions['catering_company'] ?? 0) >= 4;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CateringCompany $catering_company): bool
    {
        return ($user->role->permissions['catering_company'] ?? 0) >= 3;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CateringCompany $catering_company): bool
    {
        return ($user->role->permissions['catering_company'] ?? 0) >= 4;
    }
}
