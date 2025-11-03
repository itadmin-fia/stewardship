<?php

namespace App\Policies;

use App\Models\ObjectComment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ObjectCommentPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->admin) {
            return true;
        }
        
        //info('Permissions: ' + $user->role->permissions.join(","));
    
        return null;
    }
    
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return ($user->role->permissions['comments'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ObjectComment $comment): bool
    {
        return ($user->role->permissions['comments'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return ($user->role->permissions['comments'] ?? 0) >= 3;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ObjectComment $comment): bool
    {
        return ($user->role->permissions['comments'] ?? 0) >= 2;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ObjectComment $comment): bool
    {
        return ($user->role->permissions['comments'] ?? 0) >= 4;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ObjectComment $comment): bool
    {
        return ($user->role->permissions['comments'] ?? 0) >= 3;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ObjectComment $comment): bool
    {
        return ($user->role->permissions['comments'] ?? 0) >= 4;
    }
}
