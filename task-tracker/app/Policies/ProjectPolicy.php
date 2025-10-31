<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view projects list
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Project $project): bool
    {
        // Admin can view all projects
        if ($user->hasRole('admin')) {
            return true;
        }

        // Users can view projects they are assigned to
        return $project->users->contains($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only Admin and Project Manager can create projects
        return $user->hasAnyRole(['admin', 'project_manager']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project $project): bool
    {
        // Admin can update all projects
        if ($user->hasRole('admin')) {
            return true;
        }

        // Project Manager can update projects they created or are assigned to
        if ($user->hasRole('project_manager')) {
            return $project->created_by === $user->id || $project->users->contains($user);
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project): bool
    {
        // Only Admin can delete projects
        if ($user->hasRole('admin')) {
            return true;
        }

        // Project Manager can delete projects they created
        if ($user->hasRole('project_manager')) {
            return $project->created_by === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project $project): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return $user->hasRole('admin');
    }
}