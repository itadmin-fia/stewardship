<?php

namespace App\Policies;

use App\Models\LeaveRequest;
use App\Models\User;
use App\Helpers\CacheHelper;

class LeaveRequestPolicy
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
     * Determine whether the user can view the list of requests.
     */
    public function viewAny(User $user): bool
    {
        // Permission 1+ allows seeing the index (filtered by ownership in controller)
        return ($user->role->permissions['leave_request'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can view a specific request.
     */
    public function view(User $user, LeaveRequest $leave_request): bool
    {
        $permission = $user->role->permissions['leave_request'] ?? 0;

        // Can view if they own it, or if they have elevated permissions (> 5) to see others
        if ($leave_request->user_id === $user->id) {
            return $permission >= 1;
        }

        return $permission >= 5;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return ($user->role->permissions['leave_request'] ?? 0) >= 1;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LeaveRequest $leave_request): bool
    {
        $permission = $user->role->permissions['leave_request'] ?? 0;

        // Admins/HR can update anything
        if ($permission > 5) {
            return true;
        }

        // Users can update their own ONLY if it hasn't been actioned (approved/denied) yet
        if ($leave_request->user_id === $user->id) {
            return $permission >= 2 && is_null($leave_request->approved_date);
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LeaveRequest $leave_request): bool
    {
        $permission = $user->role->permissions['leave_request'] ?? 0;

        if ($permission >= 5) {
            return true;
        }

        // Users can delete their own pending requests
        if ($leave_request->user_id === $user->id) {
            return $permission >= 4 && is_null($leave_request->approved_date);
        }

        return false;
    }

    /**
     * Custom policy for Approving/Denying (used in controller)
     */
    public function approve(User $user, LeaveRequest $leave_request): bool
    {
        $permission = $user->role->permissions['leave_request'] ?? 0;

        // Users cannot approve their own requests regardless of permission level
        if ($leave_request->user_id === $user->id) {
            return false;
        }

        return $permission >= 5;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, LeaveRequest $leave_request): bool
    {
        return ($user->role->permissions['leave_request'] ?? 0) >= 3;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, LeaveRequest $leave_request): bool
    {
        return ($user->role->permissions['leave_request'] ?? 0) >= 4;
    }
}