<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TimeLog;
use App\Traits\LogsTaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TaskTimecardController extends Controller
{
    use LogsTaskActivity;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a new timecard entry for a task.
     */
    public function store(Request $request, Task $task)
    {
        // Check if user can view the task (must be part of the project)
        Gate::authorize('view', $task);

        // Validate the timecard data
        $validated = $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'hours' => 'required|numeric|min:0.01|max:24',
            'description' => 'required|string|max:1000',
        ], [
            'date.before_or_equal' => 'The date cannot be in the future.',
            'hours.min' => 'Hours must be at least 0.01 (approximately 1 minute).',
            'hours.max' => 'Hours cannot exceed 24 hours per entry.',
            'description.required' => 'Please provide a description of the work done.',
        ]);

        // Convert hours to minutes for storage
        // Format: 1.00 = 60 minutes, 0.50 = 30 minutes, 0.75 = 45 minutes
        $minutes = round($validated['hours'] * 60);

        // Create timecard entry (using TimeLog model)
        $timeLog = TimeLog::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'start_time' => $validated['date'] . ' 00:00:00',
            'end_time' => $validated['date'] . ' 00:00:00',
            'duration' => $minutes,
            'description' => $validated['description'],
            'is_running' => false,
        ]);

        // Update task actual time
        $task->increment('actual_time', $minutes);

        // Log activity
        $this->logTaskActivity(
            $task->id,
            'timecard_added',
            Auth::user()->name . ' logged ' . $validated['hours'] . ' hours',
            ['hours' => $validated['hours'], 'date' => $validated['date']]
        );

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Timecard entry added successfully.')
            ->withFragment('timecard');
    }

    /**
     * Update an existing timecard entry.
     */
    public function update(Request $request, Task $task, TimeLog $timeLog)
    {
        // Only the owner can update their timecard
        if ($timeLog->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Ensure the timecard belongs to the task
        if ($timeLog->task_id !== $task->id) {
            abort(404, 'Timecard not found for this task.');
        }

        // Validate the timecard data
        $validated = $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'hours' => 'required|numeric|min:0.01|max:24',
            'description' => 'required|string|max:1000',
        ], [
            'date.before_or_equal' => 'The date cannot be in the future.',
            'hours.min' => 'Hours must be at least 0.01 (approximately 1 minute).',
            'hours.max' => 'Hours cannot exceed 24 hours per entry.',
            'description.required' => 'Please provide a description of the work done.',
        ]);

        // Calculate the difference in minutes
        // Format: 1.00 = 60 minutes, 0.50 = 30 minutes, 0.75 = 45 minutes
        $oldMinutes = $timeLog->duration;
        $newMinutes = round($validated['hours'] * 60);
        $difference = $newMinutes - $oldMinutes;

        // Update timecard entry
        $timeLog->update([
            'start_time' => $validated['date'] . ' 00:00:00',
            'end_time' => $validated['date'] . ' 00:00:00',
            'duration' => $newMinutes,
            'description' => $validated['description'],
        ]);

        // Update task actual time
        if ($difference != 0) {
            $task->increment('actual_time', $difference);
        }

        // Log activity
        $this->logTaskActivity(
            $task->id,
            'timecard_updated',
            Auth::user()->name . ' updated timecard entry to ' . $validated['hours'] . ' hours'
        );

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Timecard entry updated successfully.')
            ->withFragment('timecard');
    }

    /**
     * Delete a timecard entry.
     */
    public function destroy(Task $task, TimeLog $timeLog)
    {
        // Only the owner can delete their timecard
        if ($timeLog->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Decrease task actual time
        $task->decrement('actual_time', $timeLog->duration);

        // Log activity before deletion
        $hours = $timeLog->duration / 60;
        $this->logTaskActivity(
            $task->id,
            'timecard_deleted',
            Auth::user()->name . ' deleted a timecard entry of ' . $hours . ' hours'
        );

        // Delete the timecard
        $timeLog->delete();

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Timecard entry deleted successfully.')
            ->withFragment('timecard');
    }
}
