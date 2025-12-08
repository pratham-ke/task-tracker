<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\TaskComment;
use App\Traits\LogsTaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    use LogsTaskActivity;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Task::with(['project', 'assignee', 'creator']);

        // Filter by user's accessible tasks if not admin
        if (!Auth::user()->hasRole('admin')) {
            $query->whereHas('project.users', function($q) {
                $q->where('user_id', Auth::id());
            });
        }

        // Apply filters
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $tasks = $query->latest()->paginate(15);

        // Get filter options
        $projects = Auth::user()->hasRole('admin') 
            ? Project::all() 
            : Auth::user()->projects;
            
        $users = User::where('is_active', true)->get();

        return view('tasks.index', compact('tasks', 'projects', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $projects = Auth::user()->hasRole('admin') 
            ? Project::all() 
            : Auth::user()->projects;

        $users = User::where('is_active', true)->get();
        $selectedProject = $request->get('project_id');

        return view('tasks.create', compact('projects', 'users', 'selectedProject'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:task,bug,user_story',
            'description' => 'nullable|string',
            'priority' => 'required|in:blocker,critical,major,minor,trivial',
            'status' => 'required|in:to_do,in_progress,qa_review,pass,client_review,on_hold,on_staging,ready_for_live,on_live,done,cancelled,discussion,deferred',
            'estimated_hours' => 'nullable|numeric|min:0.01|max:1000',
            'due_date' => 'nullable|date',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'reporter_id' => 'nullable|exists:users,id',
        ]);

        // Check if user can create tasks in this project
        $project = Project::findOrFail($validated['project_id']);
        Gate::authorize('create', [Task::class, $project]);

        // Convert hours to minutes for storage
        // Format: 1.00 = 60 minutes, 0.50 = 30 minutes, 0.75 = 45 minutes
        $estimatedMinutes = $validated['estimated_hours'] ? round($validated['estimated_hours'] * 60) : null;

        // Clean up description - remove empty HTML tags
        $description = $validated['description'] ?? null;
        if ($description && (trim(strip_tags($description)) === '' || $description === '<p><br></p>')) {
            $description = null;
        }

        $task = Task::create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'description' => $description,
            'priority' => $validated['priority'],
            'status' => $validated['status'],
            'estimated_time' => $estimatedMinutes,
            'due_date' => $validated['due_date'],
            'project_id' => $validated['project_id'],
            'assigned_to' => $validated['assigned_to'],
            'reporter_id' => $validated['reporter_id'] ?? Auth::id(),
            'created_by' => Auth::id(),
        ]);

        // Log activity
        $this->logTaskActivity(
            $task->id,
            'created',
            Auth::user()->name . ' created this task'
        );

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        // Load all relationships needed for the task view
        $task->load([
            'project.users', 
            'assignee', 
            'creator', 
            'comments.user', 
            'attachments.uploader',
            'timeLogs.user',
            'activities.user'
        ]);

        // Get project users for @ mentions
        $projectUsers = $task->project->users;

        return view('tasks.show', compact('task', 'projectUsers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        $projects = Auth::user()->hasRole('admin') 
            ? Project::all() 
            : Auth::user()->projects;

        $users = User::where('is_active', true)->get();

        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:task,bug,user_story',
            'description' => 'nullable|string',
            'priority' => 'required|in:blocker,critical,major,minor,trivial',
            'status' => 'required|in:to_do,in_progress,qa_review,pass,client_review,on_hold,on_staging,ready_for_live,on_live,done,cancelled,discussion,deferred',
            'estimated_hours' => 'nullable|numeric|min:0.01|max:1000',
            'due_date' => 'nullable|date',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'reporter_id' => 'nullable|exists:users,id',
        ]);

        // Convert hours to minutes for storage
        // Format: 1.00 = 60 minutes, 0.50 = 30 minutes, 0.75 = 45 minutes
        $estimatedMinutes = $validated['estimated_hours'] ? round($validated['estimated_hours'] * 60) : null;

        // Clean up description - remove empty HTML tags
        $description = $validated['description'] ?? null;
        if ($description && (trim(strip_tags($description)) === '' || $description === '<p><br></p>')) {
            $description = null;
        }

        // Track changes for activity log
        $changes = [];
        $descriptions = [];

        // Prepare data for update
        $updateData = [
            'title' => $validated['title'],
            'type' => $validated['type'],
            'description' => $description,
            'priority' => $validated['priority'],
            'status' => $validated['status'],
            'estimated_time' => $estimatedMinutes,
            'due_date' => $validated['due_date'],
            'project_id' => $validated['project_id'],
            'assigned_to' => $validated['assigned_to'],
            'reporter_id' => $validated['reporter_id'],
        ];

        foreach ($updateData as $key => $value) {
            if ($task->$key != $value) {
                $changes[$key] = ['old' => $task->$key, 'new' => $value];
                
                // Create human-readable descriptions
                if ($key === 'status') {
                    $descriptions[] = 'changed status from ' . ucfirst(str_replace('_', ' ', $task->$key)) . ' to ' . ucfirst(str_replace('_', ' ', $value));
                } elseif ($key === 'assigned_to') {
                    $oldUser = $task->$key ? User::find($task->$key)->name : 'Unassigned';
                    $newUser = $value ? User::find($value)->name : 'Unassigned';
                    $descriptions[] = 'changed assignee from ' . $oldUser . ' to ' . $newUser;
                } elseif ($key === 'priority') {
                    $descriptions[] = 'changed priority from ' . ucfirst($task->$key) . ' to ' . ucfirst($value);
                } elseif ($key === 'estimated_time') {
                    $oldHours = $task->$key ? number_format($task->$key / 60, 2) : '0';
                    $newHours = $value ? number_format($value / 60, 2) : '0';
                    $descriptions[] = 'changed estimated time from ' . $oldHours . ' hours to ' . $newHours . ' hours';
                }
            }
        }

        $task->update($updateData);

        // Log activity if there were changes
        if (!empty($changes)) {
            $this->logTaskActivity(
                $task->id,
                'updated',
                Auth::user()->name . ' ' . implode(', ', $descriptions),
                $changes
            );
        }

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }

    /**
     * Add a comment to the task.
     */
    public function addComment(Request $request, Task $task)
    {
        Gate::authorize('view', $task);

        $validated = $request->validate([
            'comment' => 'required|string',
        ]);

        $comment = TaskComment::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        // Log activity
        $this->logTaskActivity(
            $task->id,
            'commented',
            Auth::user()->name . ' added a comment'
        );

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Comment added successfully.')
            ->withFragment('comments');
    }

    /**
     * Update task status via AJAX.
     */
    public function updateStatus(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'status' => 'required|in:to_do,in_progress,qa_review,pass,client_review,on_hold,on_staging,ready_for_live,on_live,done,cancelled,discussion,deferred',
        ]);

        $oldStatus = $task->status;
        $task->update(['status' => $validated['status']]);

        // Log activity
        $this->logTaskActivity(
            $task->id,
            'status_changed',
            Auth::user()->name . ' changed status from ' . ucfirst(str_replace('_', ' ', $oldStatus)) . ' to ' . ucfirst(str_replace('_', ' ', $validated['status'])),
            ['status' => ['old' => $oldStatus, 'new' => $validated['status']]]
        );

        return response()->json([
            'success' => true,
            'message' => 'Task status updated successfully.',
            'status' => $task->status,
            'status_color' => $task->status_color,
        ]);
    }

    /**
     * Update task progress percentage via AJAX.
     */
    public function updateProgress(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'progress_percentage' => 'required|integer|min:0|max:100',
        ]);

        $oldProgress = $task->progress_percentage;
        $task->update(['progress_percentage' => $validated['progress_percentage']]);

        // Log activity
        $this->logTaskActivity(
            $task->id,
            'progress_updated',
            Auth::user()->name . ' updated progress from ' . $oldProgress . '% to ' . $validated['progress_percentage'] . '%',
            ['progress_percentage' => ['old' => $oldProgress, 'new' => $validated['progress_percentage']]]
        );

        return response()->json([
            'success' => true,
            'message' => 'Task progress updated successfully.',
            'progress_percentage' => $task->progress_percentage,
        ]);
    }

    /**
     * Get tasks for Kanban board.
     */
    public function kanban(Request $request)
    {
        $projectId = $request->get('project_id');
        
        $query = Task::with(['assignee', 'project']);

        if ($projectId) {
            $query->where('project_id', $projectId);
        } elseif (!Auth::user()->hasRole('admin')) {
            $query->whereHas('project.users', function($q) {
                $q->where('user_id', Auth::id());
            });
        }

        $tasks = $query->orderBy('order')->get()->groupBy('status');

        $projects = Auth::user()->hasRole('admin') 
            ? Project::all() 
            : Auth::user()->projects;

        return view('tasks.kanban', compact('tasks', 'projects', 'projectId'));
    }
}