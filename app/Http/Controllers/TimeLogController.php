<?php

namespace App\Http\Controllers;

use App\Models\TimeLog;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        
        // Get user's running time log
        $runningTimeLog = TimeLog::where('user_id', $user->id)
            ->where('is_running', true)
            ->with('task.project')
            ->first();

        // Get user's accessible tasks
        $query = Task::with(['project', 'assignee']);
        
        if (!$user->hasRole('admin')) {
            $query->whereHas('project.users', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        $tasks = $query->whereNotIn('status', ['done'])->get();

        // Get recent time logs
        $recentTimeLogs = TimeLog::where('user_id', $user->id)
            ->with(['task.project'])
            ->latest()
            ->take(10)
            ->get();

        // Get projects for filter
        $projects = $user->hasRole('admin') 
            ? Project::all() 
            : $user->projects;

        return view('time-logs.index', compact(
            'runningTimeLog',
            'tasks',
            'recentTimeLogs',
            'projects'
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
     * Show time tracking report.
     */
    public function report(Request $request)
    {
        $user = Auth::user();
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $query = TimeLog::with(['task.project', 'user'])
            ->whereBetween('start_time', [$startDate, $endDate]);

        if (!$user->hasRole('admin')) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('user_id') && $user->hasRole('admin')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('project_id')) {
            $query->whereHas('task', function($q) use ($request) {
                $q->where('project_id', $request->project_id);
            });
        }

        $timeLogs = $query->latest('start_time')->paginate(20);

        // Calculate totals
        $totalDuration = $query->sum('duration');
        $totalHours = floor($totalDuration / 60);
        $totalMinutes = $totalDuration % 60;

        // Get filter options
        $users = $user->hasRole('admin') ? \App\Models\User::all() : collect([$user]);
        $projects = $user->hasRole('admin') 
            ? Project::all() 
            : $user->projects;

        return view('time-logs.report', compact(
            'timeLogs',
            'totalHours',
            'totalMinutes',
            'startDate',
            'endDate',
            'users',
            'projects'
        ));
    }
}