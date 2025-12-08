<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\TaskComment;
use App\Services\TaskService;
use App\Traits\LogsTaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TaskControllerRefactored extends Controller
{
    use LogsTaskActivity;

    public function __construct(
        private TaskService $taskService
    ) {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Task::with(['project', 'assignee', 'creator']);

        if (!Auth::user()->hasRole('admin')) {
            $query->whereHas('project.users', function($q) {
                $q->where('user_id', Auth::id());
            });
        }

        // Apply filters
        $this->applyFilters($query, $request);

        $tasks = $query->latest()->paginate(15);
        $projects = $this->getUserProjects();
        $users = User::where('is_active', true)->get();

        return view('tasks.index', compact('tasks', 'projects', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $projects = $this->getUserProjects();
        $users = User::where('is_active', true)->get();
        $selectedProject = $request->get('project_id');

        return view('tasks.create', compact('projects', 'users', 'selectedProject'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateTaskData($request);

        $project = Project::findOrFail($validated['project_id']);
        Gate::authorize('create', [Task::class, $project]);

        $task = $this->taskService->createTask($validated);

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
            'project.users', 
            'assignee', 
            'creator', 
            'comments.user', 
            'attachments.uploader',
            'timeLogs.user',
            'activities.user'
        ]);

        $projectUsers = $task->project->users;

        return view('tasks.show', compact('task', 'projectUsers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        $projects = $this->getUserProjects();
        $users = User::where('is_active', true)->get();

        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $validated = $this->validateTaskData($request);
        $this->taskService->updateTask($task, $validated);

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

        $this->logTaskActivity(
            $task->id,
            'commented',
            Auth::user()->name . ' added a comment'
        );

        return back()->with('success', 'Comment added successfully.');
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

        $this->taskService->updateStatus($task, $validated['status']);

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

        $this->taskService->updateProgress($task, $validated['progress_percentage']);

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

        $tasks = $query->get()->groupBy('status');
        $projects = $this->getUserProjects();

        return view('tasks.kanban', compact('tasks', 'projects', 'projectId'));
    }

    /**
     * Apply filters to the query.
     */
    private function applyFilters($query, Request $request): void
    {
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
    }

    /**
     * Get projects accessible to the current user.
     */
    private function getUserProjects()
    {
        return Auth::user()->hasRole('admin') 
            ? Project::all() 
            : Auth::user()->projects;
    }

    /**
     * Validate task data.
     */
    private function validateTaskData(Request $request): array
    {
        return $request->validate([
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
    }
}
