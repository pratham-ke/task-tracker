<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Traits\LogsTaskActivity;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    use LogsTaskActivity;

    /**
     * Create a new task.
     */
    public function createTask(array $data): Task
    {
        // Convert hours to minutes
        $estimatedMinutes = isset($data['estimated_hours']) 
            ? round($data['estimated_hours'] * 60) 
            : null;

        $task = Task::create([
            'title' => $data['title'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'priority' => $data['priority'],
            'status' => $data['status'],
            'estimated_time' => $estimatedMinutes,
            'due_date' => $data['due_date'] ?? null,
            'project_id' => $data['project_id'],
            'assigned_to' => $data['assigned_to'] ?? null,
            'reporter_id' => $data['reporter_id'] ?? Auth::id(),
            'created_by' => Auth::id(),
        ]);

        $this->logTaskActivity(
            $task->id,
            'created',
            Auth::user()->name . ' created this task'
        );

        return $task;
    }

    /**
     * Update an existing task.
     */
    public function updateTask(Task $task, array $data): Task
    {
        // Convert hours to minutes
        $estimatedMinutes = isset($data['estimated_hours']) 
            ? round($data['estimated_hours'] * 60) 
            : null;

        $changes = [];
        $descriptions = [];

        $updateData = [
            'title' => $data['title'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'priority' => $data['priority'],
            'status' => $data['status'],
            'estimated_time' => $estimatedMinutes,
            'due_date' => $data['due_date'] ?? null,
            'project_id' => $data['project_id'],
            'assigned_to' => $data['assigned_to'] ?? null,
            'reporter_id' => $data['reporter_id'] ?? null,
        ];

        foreach ($updateData as $key => $value) {
            if ($task->$key != $value) {
                $changes[$key] = ['old' => $task->$key, 'new' => $value];
                $descriptions[] = $this->getChangeDescription($key, $task->$key, $value);
            }
        }

        $task->update($updateData);

        if (!empty($changes)) {
            $this->logTaskActivity(
                $task->id,
                'updated',
                Auth::user()->name . ' ' . implode(', ', $descriptions),
                $changes
            );
        }

        return $task;
    }

    /**
     * Update task status.
     */
    public function updateStatus(Task $task, string $status): Task
    {
        $oldStatus = $task->status;
        $task->update(['status' => $status]);

        $this->logTaskActivity(
            $task->id,
            'status_changed',
            Auth::user()->name . ' changed status from ' . 
            ucfirst(str_replace('_', ' ', $oldStatus)) . ' to ' . 
            ucfirst(str_replace('_', ' ', $status)),
            ['status' => ['old' => $oldStatus, 'new' => $status]]
        );

        return $task;
    }

    /**
     * Update task progress.
     */
    public function updateProgress(Task $task, int $progress): Task
    {
        $oldProgress = $task->progress_percentage;
        $task->update(['progress_percentage' => $progress]);

        $this->logTaskActivity(
            $task->id,
            'progress_updated',
            Auth::user()->name . ' updated progress from ' . $oldProgress . '% to ' . $progress . '%',
            ['progress_percentage' => ['old' => $oldProgress, 'new' => $progress]]
        );

        return $task;
    }

    /**
     * Get human-readable change description.
     */
    private function getChangeDescription(string $key, $oldValue, $newValue): string
    {
        return match($key) {
            'status' => 'changed status from ' . ucfirst(str_replace('_', ' ', $oldValue)) . 
                       ' to ' . ucfirst(str_replace('_', ' ', $newValue)),
            'assigned_to' => 'changed assignee from ' . 
                           ($oldValue ? User::find($oldValue)->name : 'Unassigned') . 
                           ' to ' . ($newValue ? User::find($newValue)->name : 'Unassigned'),
            'priority' => 'changed priority from ' . ucfirst($oldValue) . ' to ' . ucfirst($newValue),
            'estimated_time' => 'changed estimated time from ' . 
                              ($oldValue ? number_format($oldValue / 60, 2) : '0') . ' hours to ' . 
                              ($newValue ? number_format($newValue / 60, 2) : '0') . ' hours',
            default => 'updated ' . str_replace('_', ' ', $key),
        };
    }
}
