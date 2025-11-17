<?php

namespace App\Traits;

use App\Models\TaskActivity;
use Illuminate\Support\Facades\Auth;

trait LogsTaskActivity
{
    /**
     * Log a task activity.
     *
     * @param int $taskId
     * @param string $activityType
     * @param string $description
     * @param array|null $changes
     * @return TaskActivity
     */
    protected function logTaskActivity($taskId, $activityType, $description, $changes = null)
    {
        return TaskActivity::create([
            'task_id' => $taskId,
            'user_id' => Auth::id(),
            'activity_type' => $activityType,
            'description' => $description,
            'changes' => $changes,
        ]);
    }
}