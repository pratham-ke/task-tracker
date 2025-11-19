<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display calendar view.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get projects for filter
        $projects = $user->hasRole('admin') 
            ? Project::all() 
            : $user->projects;

        return view('calendar.index', compact('projects'));
    }

    /**
     * Get calendar events.
     */
    public function events(Request $request)
    {
        $user = Auth::user();
        
        $query = Task::with(['project', 'assignee']);

        // Filter by user's accessible tasks if not admin
        if (!$user->hasRole('admin')) {
            $query->whereHas('project.users', function($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        // Apply filters
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Get tasks with due dates
        $tasks = $query->whereNotNull('due_date')->get();

        // Format events for FullCalendar
        $events = $tasks->map(function ($task) {
            $color = match($task->priority) {
                'critical' => '#EF4444',
                'major' => '#F97316',
                'medium' => '#EAB308',
                'low' => '#22C55E',
                default => '#6B7280',
            };

            return [
                'id' => $task->id,
                'title' => $task->title,
                'start' => $task->due_date->format('Y-m-d'),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'textColor' => '#FFFFFF',
                'extendedProps' => [
                    'project' => $task->project->name,
                    'assignee' => $task->assignee ? $task->assignee->name : 'Unassigned',
                    'status' => $task->status,
                    'priority' => $task->priority,
                    'description' => $task->description,
                    'url' => route('tasks.show', $task),
                ],
            ];
        });

        // Add project milestones (project end dates)
        $projects = $user->hasRole('admin') 
            ? Project::whereNotNull('end_date')->get()
            : $user->projects()->whereNotNull('end_date')->get();

        $projectEvents = $projects->map(function ($project) {
            return [
                'id' => 'project-' . $project->id,
                'title' => $project->name . ' (Deadline)',
                'start' => $project->end_date->format('Y-m-d'),
                'backgroundColor' => $project->color,
                'borderColor' => $project->color,
                'textColor' => '#FFFFFF',
                'extendedProps' => [
                    'type' => 'project_deadline',
                    'project' => $project->name,
                    'description' => $project->description,
                    'url' => route('projects.show', $project),
                ],
            ];
        });

        // Add holidays
        $startDate = $request->get('start');
        $endDate = $request->get('end');
        
        $holidaysQuery = Holiday::query();
        if ($startDate && $endDate) {
            $holidaysQuery->whereBetween('date', [$startDate, $endDate]);
        }
        
        $holidays = $holidaysQuery->get();
        
        $holidayEvents = $holidays->map(function ($holiday) {
            return [
                'id' => 'holiday-' . $holiday->id,
                'title' => '🎉 ' . $holiday->title,
                'start' => $holiday->date->format('Y-m-d'),
                'backgroundColor' => '#10B981',
                'borderColor' => '#10B981',
                'textColor' => '#FFFFFF',
                'display' => 'background',
                'extendedProps' => [
                    'type' => 'holiday',
                    'description' => $holiday->description,
                ],
            ];
        });

        return response()->json($events->merge($projectEvents)->merge($holidayEvents));
    }
}