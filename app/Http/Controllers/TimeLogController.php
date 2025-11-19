<?php

namespace App\Http\Controllers;

use App\Models\TimeLog;
use App\Models\Task;
use App\Models\Project;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TimeLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display time tracking interface.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Date range filters
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        $projectId = $request->get('project_id');

        // Build query for time logs
        $query = TimeLog::with(['task.project'])
            ->where('user_id', $user->id)
            ->whereBetween('start_time', [$startDate, $endDate])
            ->where('is_running', false);

        if ($projectId) {
            $query->whereHas('task', function($q) use ($projectId) {
                $q->where('project_id', $projectId);
            });
        }

        // Get paginated time logs
        $timeLogs = $query->orderBy('start_time', 'desc')->paginate(50);

        // Calculate monthly target
        $currentMonth = now()->format('Y-m');
        $monthStart = now()->startOfMonth()->format('Y-m-d');
        $monthEnd = now()->endOfMonth()->format('Y-m-d');
        
        $workingDays = Holiday::getWorkingDays($monthStart, $monthEnd);
        $monthlyTargetHours = $workingDays * 8;

        // Calculate achieved hours for current month
        $achievedMinutes = TimeLog::where('user_id', $user->id)
            ->whereBetween('start_time', [$monthStart, $monthEnd])
            ->where('is_running', false)
            ->sum('duration');
        
        $achievedHours = round($achievedMinutes / 60, 2);

        // Calculate total hours in selected range
        $totalMinutes = $query->sum('duration');
        $totalHours = floor($totalMinutes / 60);
        $totalMinutesRemainder = $totalMinutes % 60;

        // Get projects for filter
        $projects = $user->hasRole('admin') 
            ? Project::orderBy('name')->get()
            : $user->projects()->orderBy('name')->get();

        // Get running time log
        $runningTimeLog = TimeLog::where('user_id', $user->id)
            ->where('is_running', true)
            ->with('task.project')
            ->first();

        return view('time-logs.index', compact(
            'timeLogs',
            'projects',
            'startDate',
            'endDate',
            'projectId',
            'totalHours',
            'totalMinutesRemainder',
            'monthlyTargetHours',
            'achievedHours',
            'runningTimeLog'
        ));
    }

    /**
     * Start time tracking for a task.
     */
    public function start(Request $request, Task $task)
    {
        $user = Auth::user();

        // Stop any running time logs
        TimeLog::where('user_id', $user->id)
            ->where('is_running', true)
            ->get()
            ->each(function ($timeLog) {
                $timeLog->stop();
            });

        // Start new time log
        $timeLog = TimeLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'start_time' => now(),
            'is_running' => true,
            'description' => $request->get('description'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Time tracking started for task: ' . $task->title,
            'time_log' => $timeLog->load('task.project'),
        ]);
    }

    /**
     * Stop time tracking.
     */
    public function stop(TimeLog $timeLog)
    {
        if ($timeLog->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $timeLog->stop();

        return response()->json([
            'success' => true,
            'message' => 'Time tracking stopped',
            'duration' => $timeLog->formatted_duration,
        ]);
    }

    /**
     * Update time log entry.
     */
    public function update(Request $request, TimeLog $timeLog)
    {
        if ($timeLog->user_id !== Auth::id() && !Auth::user()->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
        ]);

        $timeLog->update([
            'description' => $validated['description'],
            'duration' => $validated['duration'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Time log updated successfully',
            'time_log' => $timeLog->load('task.project'),
        ]);
    }

    /**
     * Delete time log entry.
     */
    public function destroy(TimeLog $timeLog)
    {
        if ($timeLog->user_id !== Auth::id() && !Auth::user()->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $timeLog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Time log deleted successfully',
        ]);
    }

    /**
     * Show time tracking report (legacy support).
     */
    public function report(Request $request)
    {
        return redirect()->route('time-logs.index', $request->all());
    }
}
