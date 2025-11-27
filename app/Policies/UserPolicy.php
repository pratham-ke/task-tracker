<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view user list
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // Can view own profile
        if ($user->id === $model->id) {
            return true;
        }

        // Admin can view all
        if ($user->hasRole('admin')) {
            return true;
        }

        // Users with view_all_profiles permission can view all
        if ($user->hasPermissionTo('view_all_profiles')) {
            return true;
        }

        // Can view if in same project
        return $user->projects->intersect($model->projects)->isNotEmpty();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasPermissionTo('manage_team');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        // Can edit own profile
        if ($user->id === $model->id) {
            return true;
        }

        // Admin with edit permission can edit all
        return $user->hasRole('admin') || $user->hasPermissionTo('edit_all_profiles');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Cannot delete self
        if ($user->id === $model->id) {
            return false;
        }

        // Only admin can delete users
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can manage permissions.
     */
    public function managePermissions(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasPermissionTo('manage_permissions');
    }

    /**
     * Determine whether the user can manage team.
     */
    public function manageTeam(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasPermissionTo('manage_team');
    }
}
