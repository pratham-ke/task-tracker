<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\TimeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display reports dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Get basic statistics
        if ($user->hasRole('admin')) {
            $totalProjects = Project::count();
            $totalTasks = Task::count();
            $totalUsers = User::where('is_active', true)->count();
            $totalTimeLogged = TimeLog::sum('duration');
        } else {
            $userProjectIds = $user->projects->pluck('id');
            $totalProjects = $user->projects->count();
            $totalTasks = Task::whereIn('project_id', $userProjectIds)->count();
            $totalUsers = User::whereHas('projects', function($q) use ($userProjectIds) {
                $q->whereIn('project_id', $userProjectIds);
            })->count();
            $totalTimeLogged = TimeLog::whereHas('task', function($q) use ($userProjectIds) {
                $q->whereIn('project_id', $userProjectIds);
            })->sum('duration');
        }

        // Task status distribution
        $taskStatusData = $user->hasRole('admin')
            ? Task::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray()
            : Task::whereIn('project_id', $user->projects->pluck('id'))
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();

        // Priority distribution
        $priorityData = $user->hasRole('admin')
            ? Task::select('priority', DB::raw('count(*) as count'))
                ->groupBy('priority')
                ->pluck('count', 'priority')
                ->toArray()
            : Task::whereIn('project_id', $user->projects->pluck('id'))
                ->select('priority', DB::raw('count(*) as count'))
                ->groupBy('priority')
                ->pluck('count', 'priority')
                ->toArray();

        // Project completion rates
        $projects = $user->hasRole('admin') 
            ? Project::with('tasks')->get()
            : $user->projects()->with('tasks')->get();

        $projectData = $projects->map(function ($project) {
            return [
                'name' => $project->name,
                'completion' => $project->completion_percentage,
                'total_tasks' => $project->tasks->count(),
                'completed_tasks' => $project->tasks->where('status', 'done')->count(),
            ];
        });

        // Recent activity
        $recentTasks = $user->hasRole('admin')
            ? Task::with(['project', 'assignee'])
                ->latest('updated_at')
                ->take(10)
                ->get()
            : Task::whereIn('project_id', $user->projects->pluck('id'))
                ->with(['project', 'assignee'])
                ->latest('updated_at')
                ->take(10)
                ->get();

        return view('reports.index', compact(
            'totalProjects',
            'totalTasks',
            'totalUsers',
            'totalTimeLogged',
            'taskStatusData',
            'priorityData',
            'projectData',
            'recentTasks'
        ));
    }

    /**
     * Generate project report.
     */
    public function project(Project $project)
    {
        $user = Auth::user();

        // Check access
        if (!$user->hasRole('admin') && !$project->users->contains($user)) {
            abort(403, 'You do not have access to this project.');
        }

        $project->load(['tasks.assignee', 'users', 'creator']);

        // Calculate statistics
        $stats = [
            'total_tasks' => $project->tasks->count(),
            'completed_tasks' => $project->tasks->where('status', 'done')->count(),
            'in_progress_tasks' => $project->tasks->where('status', 'in_progress')->count(),
            'overdue_tasks' => $project->tasks->filter(function($task) {
                return $task->due_date && $task->due_date->isPast() && $task->status !== 'done';
            })->count(),
            'total_estimated_time' => $project->tasks->sum('estimated_time'),
            'total_actual_time' => $project->tasks->sum('actual_time'),
        ];

        // Task distribution by status
        $statusDistribution = $project->tasks->groupBy('status')->map->count();

        // Task distribution by priority
        $priorityDistribution = $project->tasks->groupBy('priority')->map->count();

        // Team performance
        $teamPerformance = $project->users->map(function ($user) use ($project) {
            $userTasks = $project->tasks->where('assigned_to', $user->id);
            return [
                'user' => $user,
                'total_tasks' => $userTasks->count(),
                'completed_tasks' => $userTasks->where('status', 'done')->count(),
                'completion_rate' => $userTasks->count() > 0 
                    ? round(($userTasks->where('status', 'done')->count() / $userTasks->count()) * 100, 1)
                    : 0,
            ];
        });

        return view('reports.project', compact(
            'project',
            'stats',
            'statusDistribution',
            'priorityDistribution',
            'teamPerformance'
        ));
    }

    /**
     * Generate user report.
     */
    public function user(User $user)
    {
        $currentUser = Auth::user();

        // Check access
        if (!$currentUser->hasRole('admin')) {
            $commonProjects = $currentUser->projects->intersect($user->projects);
            if ($commonProjects->isEmpty() && $currentUser->id !== $user->id) {
                abort(403, 'You can only view reports for team members from your projects.');
            }
        }

        $user->load(['assignedTasks.project', 'projects', 'timeLogs.task']);

        // Calculate statistics
        $stats = [
            'total_tasks' => $user->assignedTasks->count(),
            'completed_tasks' => $user->assignedTasks->where('status', 'done')->count(),
            'in_progress_tasks' => $user->assignedTasks->where('status', 'in_progress')->count(),
            'overdue_tasks' => $user->assignedTasks->filter(function($task) {
                return $task->due_date && $task->due_date->isPast() && $task->status !== 'done';
            })->count(),
            'total_time_logged' => $user->timeLogs->sum('duration'),
            'projects_count' => $user->projects->count(),
        ];

        // Monthly performance (last 6 months)
        $monthlyData = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyTasks = $user->assignedTasks->filter(function($task) use ($month) {
                return $task->created_at->format('Y-m') === $month->format('Y-m');
            });
            
            $monthlyData->push([
                'month' => $month->format('M Y'),
                'tasks_assigned' => $monthlyTasks->count(),
                'tasks_completed' => $monthlyTasks->where('status', 'done')->count(),
                'time_logged' => $user->timeLogs->filter(function($log) use ($month) {
                    return $log->start_time->format('Y-m') === $month->format('Y-m');
                })->sum('duration'),
            ]);
        }

        // Project breakdown
        $projectBreakdown = $user->projects->map(function ($project) use ($user) {
            $userTasks = $project->tasks->where('assigned_to', $user->id);
            return [
                'project' => $project,
                'total_tasks' => $userTasks->count(),
                'completed_tasks' => $userTasks->where('status', 'done')->count(),
                'time_logged' => $user->timeLogs->filter(function($log) use ($project) {
                    return $log->task->project_id === $project->id;
                })->sum('duration'),
            ];
        });

        return view('reports.user', compact(
            'user',
            'stats',
            'monthlyData',
            'projectBreakdown'
        ));
    }

    /**
     * Export reports.
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'tasks');
        $format = $request->get('format', 'pdf');

        switch ($type) {
            case 'tasks':
                return $this->exportTasks($format, $request);
            case 'projects':
                return $this->exportProjects($format, $request);
            case 'time_logs':
                return $this->exportTimeLogs($format, $request);
            default:
                return back()->with('error', 'Invalid export type.');
        }
    }

    private function exportTasks($format, $request)
    {
        $user = Auth::user();
        
        $query = Task::with(['project', 'assignee', 'creator']);

        if (!$user->hasRole('admin')) {
            $query->whereHas('project.users', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $tasks = $query->get();

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.tasks-pdf', compact('tasks'));
            return $pdf->download('tasks-report-' . now()->format('Y-m-d') . '.pdf');
        }

        // Excel export would go here
        return back()->with('error', 'Excel export not implemented yet.');
    }

    private function exportProjects($format, $request)
    {
        $user = Auth::user();
        
        $projects = $user->hasRole('admin') 
            ? Project::with(['tasks', 'users', 'creator'])->get()
            : $user->projects()->with(['tasks', 'users', 'creator'])->get();

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.projects-pdf', compact('projects'));
            return $pdf->download('projects-report-' . now()->format('Y-m-d') . '.pdf');
        }

        return back()->with('error', 'Excel export not implemented yet.');
    }

    private function exportTimeLogs($format, $request)
    {
        $user = Auth::user();
        
        $query = TimeLog::with(['task.project', 'user']);

        if (!$user->hasRole('admin')) {
            $query->where('user_id', $user->id);
        }

        $timeLogs = $query->get();

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.exports.time-logs-pdf', compact('timeLogs'));
            return $pdf->download('time-logs-report-' . now()->format('Y-m-d') . '.pdf');
        }

        return back()->with('error', 'Excel export not implemented yet.');
    }
}