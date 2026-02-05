<?php

namespace App\Policies;

use App\Models\XeroApi;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class XeroApiPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->admin) {
            return true;
        }
    
        return null;
    }
    
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return ($user->role->permissions['xero_account'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, XeroApi $XeroApi): bool
    {
        return ($user->role->permissions['xero_account'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return ($user->role->permissions['xero_account'] ?? 0) >= 3;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, XeroApi $XeroApi): bool
    {
        return ($user->role->permissions['xero_account'] ?? 0) >= 2;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, XeroApi $XeroApi): bool
    {
        return ($user->role->permissions['xero_account'] ?? 0) >= 4;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, XeroApi $XeroApi): bool
    {
        return ($user->role->permissions['xero_account'] ?? 0) >= 3;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, XeroApi $XeroApi): bool
    {
        return ($user->role->permissions['xero_account'] ?? 0) >= 4;
    }
}
