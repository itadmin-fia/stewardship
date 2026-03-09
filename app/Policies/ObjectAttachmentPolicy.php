<?php

namespace App\Policies;

use App\Models\ObjectAttachment;
use App\Models\User;

class ObjectAttachmentPolicy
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
        return ($user->role->permissions['attachments'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ObjectAttachment $attachment): bool
    {
        return ($user->role->permissions['attachments'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return ($user->role->permissions['attachments'] ?? 0) >= 3;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ObjectAttachment $attachment): bool
    {
        return ($user->role->permissions['attachments'] ?? 0) >= 2;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ObjectAttachment $attachment): bool
    {
        return ($user->role->permissions['attachments'] ?? 0) >= 4;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ObjectAttachment $attachment): bool
    {
        return ($user->role->permissions['attachments'] ?? 0) >= 3;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ObjectAttachment $attachment): bool
    {
        return ($user->role->permissions['attachments'] ?? 0) >= 4;
    }
}