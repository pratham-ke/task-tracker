<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view tasks list
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): bool
    {
        // Admin can view all tasks
        if ($user->hasRole('admin')) {
            return true;
        }

        // Users can view tasks in projects they are assigned to
        return $task->project->users->contains($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Project $project = null): bool
    {
        // Admin can create tasks in any project
        if ($user->hasRole('admin')) {
            return true;
        }

        // Project Manager can create tasks in projects they have access to
        if ($user->hasRole('project_manager')) {
            return $project ? $project->users->contains($user) : true;
        }

        // Developers and QA can create tasks in projects they are assigned to
        if ($project) {
            return $project->users->contains($user);
        }

        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
        // Admin can update all tasks
        if ($user->hasRole('admin')) {
            return true;
        }

        // Project Manager can update tasks in projects they have access to
        if ($user->hasRole('project_manager')) {
            return $task->project->users->contains($user);
        }

        // Users can update tasks assigned to them or tasks they created
        return $task->assigned_to === $user->id || $task->created_by === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        // Admin can delete all tasks
        if ($user->hasRole('admin')) {
            return true;
        }

        // Project Manager can delete tasks in projects they have access to
        if ($user->hasRole('project_manager')) {
            return $task->project->users->contains($user);
        }

        // Users can delete tasks they created
        return $task->created_by === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Task $task): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Task $task): bool
    {
        return $user->hasRole('admin');
    }
}