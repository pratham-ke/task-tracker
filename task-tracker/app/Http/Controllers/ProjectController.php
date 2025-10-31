<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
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
        $query = Project::with(['creator', 'users', 'tasks']);

        // Filter by user's projects if not admin
        if (!Auth::user()->hasRole('admin')) {
            $query->whereHas('users', function($q) {
                $q->where('user_id', Auth::id());
            });
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $projects = $query->latest()->paginate(12);

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Project::class);
        
        $users = User::where('is_active', true)->get();
        
        return view('projects.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Project::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'status' => 'required|in:active,completed,on_hold,cancelled',
            'color' => 'required|string|size:7',
            'users' => 'array',
            'users.*' => 'exists:users,id',
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => $validated['status'],
            'color' => $validated['color'],
            'created_by' => Auth::id(),
        ]);

        // Attach users to project
        if (isset($validated['users'])) {
            $project->users()->attach($validated['users']);
        }

        // Always attach the creator to the project
        if (!in_array(Auth::id(), $validated['users'] ?? [])) {
            $project->users()->attach(Auth::id());
        }

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        Gate::authorize('view', $project);

        $project->load(['creator', 'users', 'tasks.assignee', 'tasks.creator']);

        // Get task statistics
        $taskStats = [
            'total' => $project->tasks->count(),
            'backlog' => $project->tasks->where('status', 'backlog')->count(),
            'in_progress' => $project->tasks->where('status', 'in_progress')->count(),
            'review' => $project->tasks->where('status', 'review')->count(),
            'done' => $project->tasks->where('status', 'done')->count(),
        ];

        return view('projects.show', compact('project', 'taskStats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        Gate::authorize('update', $project);

        $users = User::where('is_active', true)->get();
        $assignedUsers = $project->users->pluck('id')->toArray();

        return view('projects.edit', compact('project', 'users', 'assignedUsers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        Gate::authorize('update', $project);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'status' => 'required|in:active,completed,on_hold,cancelled',
            'color' => 'required|string|size:7',
            'users' => 'array',
            'users.*' => 'exists:users,id',
        ]);

        $project->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => $validated['status'],
            'color' => $validated['color'],
        ]);

        // Sync users
        $users = $validated['users'] ?? [];
        
        // Always include the creator
        if (!in_array($project->created_by, $users)) {
            $users[] = $project->created_by;
        }
        
        $project->users()->sync($users);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}