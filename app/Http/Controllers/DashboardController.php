<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\TimeLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get user's projects based on role
        if ($user->hasRole('admin')) {
            $projects = Project::with(['tasks', 'users'])->latest()->take(6)->get();
            $allProjects = Project::count();
            $allTasks = Task::count();
            $allUsers = User::count();
        } else {
            $projects = $user->projects()->with(['tasks', 'users'])->latest()->take(6)->get();
            $allProjects = $user->projects()->count();
            $allTasks = Task::whereIn('project_id', $user->projects->pluck('id'))->count();
            $allUsers = User::whereHas('projects', function($query) use ($user) {
                $query->whereIn('project_id', $user->projects->pluck('id'));
            })->count();
        }

        // Get user's assigned tasks
        $myTasks = $user->assignedTasks()
            ->with(['project', 'creator'])
            ->latest()
            ->take(5)
            ->get();

        // Get pending tasks count
        $pendingTasks = $user->assignedTasks()
            ->whereNotIn('status', ['done'])
            ->count();

        // Get completed tasks count
        $completedTasks = $user->assignedTasks()
            ->where('status', 'done')
            ->count();

        // Get overdue tasks
        $overdueTasks = $user->assignedTasks()
            ->overdue()
            ->count();

        // Get total time logged this week
        $weeklyTimeLogged = TimeLog::where('user_id', $user->id)
            ->whereBetween('start_time', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('duration');

        // Get task status distribution for chart
        $taskStatusData = [];
        if ($user->hasRole('admin')) {
            $taskStatusData = Task::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();
        } else {
            $taskStatusData = Task::whereIn('project_id', $user->projects->pluck('id'))
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();
        }

        // Get recent activities (simplified)
        $recentActivities = collect();
        
        // Add recent task updates
        $recentTasks = Task::with(['assignee', 'project'])
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->map(function ($task) {
                return [
                    'type' => 'task_updated',
                    'message' => "Task '{$task->title}' was updated in {$task->project->name}",
                    'time' => $task->updated_at,
                    'user' => $task->assignee,
                ];
            });

        $recentActivities = $recentActivities->merge($recentTasks)->sortByDesc('time')->take(10);

        return view('dashboard', compact(
            'projects',
            'myTasks',
            'allProjects',
            'allTasks',
            'allUsers',
            'pendingTasks',
            'completedTasks',
            'overdueTasks',
            'weeklyTimeLogged',
            'taskStatusData',
            'recentActivities'
        ));
    }
}