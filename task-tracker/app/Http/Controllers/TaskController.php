<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\TaskComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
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
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,major,critical',
            'status' => 'required|in:backlog,in_progress,review,done',
            'estimated_time' => 'nullable|integer|min:1',
            'due_date' => 'nullable|date',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        // Check if user can create tasks in this project
        $project = Project::findOrFail($validated['project_id']);
        Gate::authorize('create', [Task::class, $project]);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => $validated['status'],
            'estimated_time' => $validated['estimated_time'],
            'due_date' => $validated['due_date'],
            'project_id' => $validated['project_id'],
            'assigned_to' => $validated['assigned_to'],
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        $task->load([
            'project', 
            'assignee', 
            'creator', 
            'comments.user', 
            'attachments.uploader',
            'timeLogs.user'
        ]);

        return view('tasks.show', compact('task'));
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
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,major,critical',
            'status' => 'required|in:backlog,in_progress,review,done',
            'estimated_time' => 'nullable|integer|min:1',
            'due_date' => 'nullable|date',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $task->update($validated);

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

        TaskComment::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Comment added successfully.');
    }

    /**
     * Update task status via AJAX.
     */
    public function updateStatus(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'status' => 'required|in:backlog,in_progress,review,done',
        ]);

        $task->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Task status updated successfully.',
            'status' => $task->status,
            'status_color' => $task->status_color,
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