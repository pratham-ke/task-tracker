<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TimeLog;
use App\Traits\LogsTaskActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TimeLogService
{
    use LogsTaskActivity;

    /**
     * Start a time log for a task.
     */
    public function startTimeLog(Task $task, ?string $description = null): TimeLog
    {
        // Stop any running time logs for this user
        $this->stopRunningTimeLogs();

        $timeLog = TimeLog::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'start_time' => now(),
            'description' => $description,
            'is_running' => true,
        ]);

        $this->logTaskActivity(
            $task->id,
            'timecard_added',
            Auth::user()->name . ' started tracking time'
        );

        return $timeLog;
    }

    /**
     * Stop a running time log.
     */
    public function stopTimeLog(TimeLog $timeLog): TimeLog
    {
        if ($timeLog->is_running) {
            $timeLog->stop();

            $this->logTaskActivity(
                $timeLog->task_id,
                'timecard_added',
                Auth::user()->name . ' logged ' . $timeLog->formatted_duration
            );
        }

        return $timeLog;
    }

    /**
     * Update a time log.
     */
    public function updateTimeLog(TimeLog $timeLog, array $data): TimeLog
    {
        $date = Carbon::parse($data['date']);
        $hours = (float) $data['hours'];
        $duration = round($hours * 60);

        $oldDuration = $timeLog->duration;
        $difference = $duration - $oldDuration;

        $timeLog->update([
            'start_time' => $date->startOfDay(),
            'end_time' => $date->startOfDay()->addMinutes($duration),
            'duration' => $duration,
            'description' => $data['description'] ?? $timeLog->description,
            'is_running' => false,
        ]);

        // Update task actual time
        $timeLog->task->increment('actual_time', $difference);

        return $timeLog;
    }

    /**
     * Delete a time log.
     */
    public function deleteTimeLog(TimeLog $timeLog): void
    {
        $task = $timeLog->task;
        $duration = $timeLog->duration;

        $timeLog->delete();

        // Update task actual time
        $task->decrement('actual_time', $duration);
    }

    /**
     * Stop all running time logs for the current user.
     */
    public function stopRunningTimeLogs(): void
    {
        TimeLog::where('user_id', Auth::id())
            ->where('is_running', true)
            ->get()
            ->each(fn($log) => $log->stop());
    }

    /**
     * Get monthly target hours (excluding weekends and holidays).
     */
    public function getMonthlyTargetHours(int $year, int $month): float
    {
        $startDate = Carbon::create($year, $month, 1);
        $endDate = $startDate->copy()->endOfMonth();
        
        $workingDays = 0;
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            if ($current->isWeekday()) {
                $workingDays++;
            }
            $current->addDay();
        }

        // 8 hours per working day
        return $workingDays * 8;
    }

    /**
     * Get achieved hours for a user in a specific month.
     */
    public function getAchievedHours(int $userId, int $year, int $month): float
    {
        $totalMinutes = TimeLog::where('user_id', $userId)
            ->whereYear('start_time', $year)
            ->whereMonth('start_time', $month)
            ->sum('duration');

        return round($totalMinutes / 60, 2);
    }
}
