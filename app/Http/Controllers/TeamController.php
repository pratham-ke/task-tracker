<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\PermissionAudit;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TeamController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display team members.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = User::with(['roles', 'assignedTasks', 'projects'])
            ->where('is_active', true);

        // If not admin, only show team members from same projects
        if (!$user->hasRole('admin')) {
            $userProjectIds = $user->projects->pluck('id');
            $query->whereHas('projects', function($q) use ($userProjectIds) {
                $q->whereIn('project_id', $userProjectIds);
            });
        }

        // Apply filters
        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->filled('project_id')) {
            $query->whereHas('projects', function($q) use ($request) {
                $q->where('project_id', $request->project_id);
            });
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $teamMembers = $query->paginate(12);

        // Get filter options
        $projects = $user->hasRole('admin') 
            ? Project::all() 
            : $user->projects;

        $roles = \Spatie\Permission\Models\Role::all();

        return view('team.index', compact('teamMembers', 'projects', 'roles'));
    }

    /**
     * Show team member details.
     */
    public function show(User $user)
    {
        $currentUser = Auth::user();
        
        // Check if current user can view this team member
        if (!$currentUser->hasRole('admin')) {
            $commonProjects = $currentUser->projects->intersect($user->projects);
            if ($commonProjects->isEmpty() && $currentUser->id !== $user->id) {
                abort(403, 'You can only view team members from your projects.');
            }
        }

        $user->load(['roles', 'projects', 'assignedTasks.project', 'createdTasks.project']);

        // Get user statistics
        $stats = [
            'total_tasks' => $user->assignedTasks->count(),
            'completed_tasks' => $user->assignedTasks->where('status', 'done')->count(),
            'in_progress_tasks' => $user->assignedTasks->where('status', 'in_progress')->count(),
            'overdue_tasks' => $user->assignedTasks->filter(function($task) {
                return $task->due_date && $task->due_date->isPast() && $task->status !== 'done';
            })->count(),
        ];

        // Get recent activities
        $recentTasks = $user->assignedTasks()
            ->with('project')
            ->latest('updated_at')
            ->take(5)
            ->get();

        // Get time logs for current month
        $monthlyTimeLogs = $user->timeLogs()
            ->with('task.project')
            ->whereBetween('start_time', [now()->startOfMonth(), now()->endOfMonth()])
            ->get();

        $monthlyHours = floor($monthlyTimeLogs->sum('duration') / 60);

        return view('team.show', compact('user', 'stats', 'recentTasks', 'monthlyHours'));
    }

    /**
     * Store a new team member.
     */
    public function store(UpdateUserRequest $request)
    {
        $this->authorize('create', User::class);

        $data = $request->validated();
        $data['password'] = Hash::make($data['password'] ?? 'password123');
        $data['is_active'] = $data['is_active'] ?? true;

        $user = User::create($data);

        if ($request->filled('role')) {
            $user->assignRole($request->role);
            PermissionAudit::log($user->id, 'role_assigned', $request->role, "Role '{$request->role}' assigned to user");
        }

        PermissionAudit::log($user->id, 'user_created', null, 'User account created via Team page');

        return back()->with('success', 'Team member added successfully.');
    }

    /**
     * Update a team member.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $data = $request->validated();

        // Handle password update
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        // Handle role change
        if ($request->filled('role')) {
            $oldRoles = $user->roles->pluck('name')->toArray();
            $user->syncRoles([$request->role]);
            
            if (!in_array($request->role, $oldRoles)) {
                PermissionAudit::log($user->id, 'role_assigned', $request->role, "Role changed to '{$request->role}'");
            }
        }

        PermissionAudit::log($user->id, 'user_updated', null, 'User profile updated via Team page');

        return back()->with('success', 'Team member updated successfully.');
    }

    /**
     * Delete a team member.
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        PermissionAudit::log($user->id, 'user_deleted', null, "User '{$user->name}' deleted via Team page");

        $user->delete();

        return back()->with('success', 'Team member deleted successfully.');
    }
}