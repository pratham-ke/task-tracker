<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\TimeLog;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserTimePerformanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display user time performance report.
     */
    public function index(Request $request)
    {
        // Check permission
        if (!Auth::user()->can('view user performance')) {
            abort(403, 'Unauthorized. You do not have permission to view user performance.');
        }

        $users = User::where('is_active', true)->orderBy('name')->get();
        $projects = Project::orderBy('name')->get();

        $userId = $request->get('user_id');
        $projectId = $request->get('project_id');
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $timeLogs = null;
        $statistics = null;
        $selectedUser = null;

        if ($userId) {
            $selectedUser = User::find($userId);
            
            $query = TimeLog::with(['task.project', 'user'])
                ->where('user_id', $userId)
                ->whereBetween('start_time', [$startDate, $endDate])
                ->where('is_running', false);

            if ($projectId) {
                $query->whereHas('task', function($q) use ($projectId) {
                    $q->where('project_id', $projectId);
                });
            }

            $timeLogs = $query->orderBy('start_time', 'desc')->paginate(50);

            // Calculate statistics
            $totalMinutes = $query->sum('duration');
            $totalHours = floor($totalMinutes / 60);
            $remainingMinutes = $totalMinutes % 60;

            // Calculate working days and expected hours
            $workingDays = Holiday::getWorkingDays($startDate, $endDate);
            $expectedHours = $workingDays * 8;

            // Group by project
            $projectBreakdown = TimeLog::select('tasks.project_id', DB::raw('SUM(time_logs.duration) as total_minutes'))
                ->join('tasks', 'time_logs.task_id', '=', 'tasks.id')
                ->where('time_logs.user_id', $userId)
                ->whereBetween('time_logs.start_time', [$startDate, $endDate])
                ->where('time_logs.is_running', false)
                ->groupBy('tasks.project_id')
                ->get()
                ->map(function($item) {
                    $project = Project::find($item->project_id);
                    return [
                        'project' => $project,
                        'hours' => floor($item->total_minutes / 60),
                        'minutes' => $item->total_minutes % 60,
                        'total_minutes' => $item->total_minutes,
                    ];
                });

            // Daily breakdown
            $dailyBreakdown = TimeLog::select(
                    DB::raw('DATE(start_time) as date'),
                    DB::raw('SUM(duration) as total_minutes')
                )
                ->where('user_id', $userId)
                ->whereBetween('start_time', [$startDate, $endDate])
                ->where('is_running', false)
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->map(function($item) {
                    return [
                        'date' => Carbon::parse($item->date)->format('M d, Y'),
                        'hours' => floor($item->total_minutes / 60),
                        'minutes' => $item->total_minutes % 60,
                    ];
                });

            $statistics = [
                'total_hours' => $totalHours,
                'total_minutes' => $remainingMinutes,
                'total_entries' => $timeLogs->total(),
                'working_days' => $workingDays,
                'expected_hours' => $expectedHours,
                'achievement_percentage' => $expectedHours > 0 ? round(($totalMinutes / 60) / $expectedHours * 100, 2) : 0,
                'project_breakdown' => $projectBreakdown,
                'daily_breakdown' => $dailyBreakdown,
            ];
        }

        return view('user-performance.index', compact(
            'users',
            'projects',
            'timeLogs',
            'statistics',
            'selectedUser',
            'userId',
            'projectId',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Export user performance report.
     */
    public function export(Request $request)
    {
        // Implementation for PDF/Excel export can be added here
        return response()->json(['message' => 'Export functionality coming soon']);
    }
}
