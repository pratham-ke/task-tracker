<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class ProjectService
{
    /**
     * Create a new project.
     */
    public function createProject(array $data): Project
    {
        $project = Project::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'status' => $data['status'] ?? 'active',
            'color' => $data['color'] ?? '#3B82F6',
            'created_by' => Auth::id(),
        ]);

        // Attach team members
        if (isset($data['team_members'])) {
            $project->users()->attach($data['team_members']);
        }

        return $project;
    }

    /**
     * Update an existing project.
     */
    public function updateProject(Project $project, array $data): Project
    {
        $project->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'status' => $data['status'] ?? 'active',
            'color' => $data['color'] ?? $project->color,
        ]);

        // Sync team members
        if (isset($data['team_members'])) {
            $project->users()->sync($data['team_members']);
        }

        return $project;
    }

    /**
     * Get project statistics.
     */
    public function getProjectStats(Project $project): array
    {
        $tasks = $project->tasks;
        
        return [
            'total_tasks' => $tasks->count(),
            'completed_tasks' => $tasks->where('status', 'done')->count(),
            'in_progress_tasks' => $tasks->where('status', 'in_progress')->count(),
            'pending_tasks' => $tasks->where('status', 'to_do')->count(),
            'overdue_tasks' => $tasks->filter(fn($task) => 
                $task->due_date && $task->due_date->isPast() && $task->status !== 'done'
            )->count(),
            'completion_percentage' => $project->completion_percentage,
            'total_estimated_time' => $project->total_estimated_time,
            'total_actual_time' => $project->total_actual_time,
        ];
    }
}
