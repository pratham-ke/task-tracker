@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your projects and tasks')

@section('content')
<!-- Welcome Section -->
<div class="card welcome-section mb-6" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="p-4 lg:p-8 text-white">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex-1 min-w-0">
                <h1 class="text-2xl lg:text-3xl font-bold mb-2">Welcome back, {{ auth()->user()->name }}! 👋</h1>
                <p class="text-lg mb-4 opacity-90">Here's what's happening with your projects today.</p>
                <div class="flex items-center gap-4 text-sm flex-wrap">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-calendar"></i>
                        <span class="hidden sm:inline">{{ now()->format('l, F j, Y') }}</span>
                        <span class="sm:hidden">{{ now()->format('M j, Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-clock"></i>
                        <span>{{ now()->format('g:i A') }}</span>
                    </div>
                </div>
            </div>
            <div class="welcome-icon hidden md:block">
                <div class="w-20 h-20 lg:w-24 lg:h-24 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-chart-line text-3xl lg:text-4xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
    <div class="card card-hover" style="padding: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <p style="font-size: 0.875rem; font-weight: 500; color: #6b7280; margin: 0 0 0.5rem 0;">Total Projects</p>
                <p style="font-size: 2rem; font-weight: 700; color: #111827; margin: 0 0 0.5rem 0;">{{ $allProjects }}</p>
                <p style="font-size: 0.75rem; color: #059669; margin: 0; display: flex; align-items: center; gap: 0.25rem;">
                    <i class="fas fa-arrow-up"></i>
                    <span>+12% from last month</span>
                </p>
            </div>
            <div style="padding: 0.75rem; background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 0.75rem;">
                <i class="fas fa-folder" style="color: white; font-size: 1.25rem;"></i>
            </div>
        </div>
    </div>

    <div class="card card-hover" style="padding: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <p style="font-size: 0.875rem; font-weight: 500; color: #6b7280; margin: 0 0 0.5rem 0;">Total Tasks</p>
                <p style="font-size: 2rem; font-weight: 700; color: #111827; margin: 0 0 0.5rem 0;">{{ $allTasks }}</p>
                <p style="font-size: 0.75rem; color: #059669; margin: 0; display: flex; align-items: center; gap: 0.25rem;">
                    <i class="fas fa-arrow-up"></i>
                    <span>+8% from last month</span>
                </p>
            </div>
            <div style="padding: 0.75rem; background: linear-gradient(135deg, #10b981, #059669); border-radius: 0.75rem;">
                <i class="fas fa-tasks" style="color: white; font-size: 1.25rem;"></i>
            </div>
        </div>
    </div>

    <div class="card card-hover" style="padding: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <p style="font-size: 0.875rem; font-weight: 500; color: #6b7280; margin: 0 0 0.5rem 0;">Pending Tasks</p>
                <p style="font-size: 2rem; font-weight: 700; color: #111827; margin: 0 0 0.5rem 0;">{{ $pendingTasks }}</p>
                <p style="font-size: 0.75rem; color: #d97706; margin: 0; display: flex; align-items: center; gap: 0.25rem;">
                    <i class="fas fa-clock"></i>
                    <span>Need attention</span>
                </p>
            </div>
            <div style="padding: 0.75rem; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 0.75rem;">
                <i class="fas fa-clock" style="color: white; font-size: 1.25rem;"></i>
            </div>
        </div>
    </div>

    <div class="card card-hover" style="padding: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <p style="font-size: 0.875rem; font-weight: 500; color: #6b7280; margin: 0 0 0.5rem 0;">Team Members</p>
                <p style="font-size: 2rem; font-weight: 700; color: #111827; margin: 0 0 0.5rem 0;">{{ $allUsers }}</p>
                <p style="font-size: 0.75rem; color: #3b82f6; margin: 0; display: flex; align-items: center; gap: 0.25rem;">
                    <i class="fas fa-users"></i>
                    <span>Active members</span>
                </p>
            </div>
            <div style="padding: 0.75rem; background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 0.75rem;">
                <i class="fas fa-users" style="color: white; font-size: 1.25rem;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 gap-6 mb-6">
    <!-- My Tasks -->
    <div class="card">
        <div style="padding: 1.5rem; border-bottom: 1px solid #e5e7eb;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin: 0;">My Recent Tasks</h3>
                <a href="{{ route('tasks.index') }}" style="color: #3b82f6; text-decoration: none; font-size: 0.875rem; font-weight: 500;">View All</a>
            </div>
        </div>
        <div style="padding: 1.5rem;">
            @if($myTasks->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach($myTasks as $task)
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem; border: 1px solid #e5e7eb; border-radius: 0.5rem; transition: all 0.2s ease;" onmouseover="this.style.backgroundColor='#f9fafb'" onmouseout="this.style.backgroundColor='transparent'">
                            <div style="display: flex; align-items: center; gap: 0.75rem; flex: 1;">
                                <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; {{ $task->priority_color }}">
                                    {{ ucfirst($task->priority) }}
                                </span>
                                <div style="flex: 1;">
                                    <h4 style="font-size: 0.875rem; font-weight: 500; color: #111827; margin: 0 0 0.25rem 0;">
                                        <a href="{{ route('tasks.show', $task) }}" style="color: inherit; text-decoration: none;" onmouseover="this.style.color='#3b82f6'" onmouseout="this.style.color='inherit'">
                                            {{ $task->title }}
                                        </a>
                                    </h4>
                                    <p style="font-size: 0.875rem; color: #6b7280; margin: 0;">{{ $task->project->name }}</p>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; {{ $task->status_color }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                                @if($task->due_date)
                                    <span style="font-size: 0.75rem; color: #6b7280;">
                                        Due {{ $task->due_date->format('M j') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 2rem 0;">
                    <i class="fas fa-tasks" style="color: #9ca3af; font-size: 3rem; margin-bottom: 1rem;"></i>
                    <p style="color: #6b7280; margin: 0;">No tasks assigned to you yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Secondary Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Task Status Chart -->
    <div class="card" style="padding: 1.5rem;">
        <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin: 0 0 1rem 0;">Task Status Overview</h3>
        <div style="position: relative; height: 16rem;">
            <canvas id="taskStatusChart"></canvas>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="card" style="padding: 1.5rem;">
        <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin: 0 0 1rem 0;">Quick Stats</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 0.875rem; color: #6b7280;">Completed Tasks</span>
                <span style="font-size: 0.875rem; font-weight: 500; color: #059669;">{{ $completedTasks }}</span>
            </div>
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 0.875rem; color: #6b7280;">Overdue Tasks</span>
                <span style="font-size: 0.875rem; font-weight: 500; color: #dc2626;">{{ $overdueTasks }}</span>
            </div>
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 0.875rem; color: #6b7280;">Weekly Hours</span>
                <span style="font-size: 0.875rem; font-weight: 500; color: #3b82f6;">{{ floor($weeklyTimeLogged / 60) }}h {{ $weeklyTimeLogged % 60 }}m</span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Projects -->
<div class="card">
    <div style="padding: 1.5rem; border-bottom: 1px solid #e5e7eb;">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: #111827; margin: 0;">Recent Projects</h3>
            <a href="{{ route('projects.index') }}" style="color: #3b82f6; text-decoration: none; font-size: 0.875rem; font-weight: 500;">View All</a>
        </div>
    </div>
    <div style="padding: 1.5rem;">
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 lg:gap-6">
                @foreach($projects as $project)
                    <div style="border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1rem; transition: all 0.3s ease;" class="card-hover">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="width: 0.75rem; height: 0.75rem; border-radius: 50%; background-color: {{ $project->color }};"></div>
                                <h4 style="font-weight: 500; color: #111827; margin: 0;">
                                    <a href="{{ route('projects.show', $project) }}" style="color: inherit; text-decoration: none;" onmouseover="this.style.color='#3b82f6'" onmouseout="this.style.color='inherit'">
                                        {{ $project->name }}
                                    </a>
                                </h4>
                            </div>
                            <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; 
                                {{ $project->status === 'active' ? 'background-color: #dcfce7; color: #166534;' : 
                                   ($project->status === 'completed' ? 'background-color: #dbeafe; color: #1e40af;' : 'background-color: #f3f4f6; color: #374151;') }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </div>
                        <p style="font-size: 0.875rem; color: #6b7280; margin: 0 0 0.75rem 0;">{{ Str::limit($project->description, 100) }}</p>
                        <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">
                            <span>{{ $project->tasks->count() }} tasks</span>
                            <span>{{ $project->completion_percentage }}% complete</span>
                        </div>
                        <div style="background-color: #e5e7eb; border-radius: 9999px; height: 0.5rem; overflow: hidden;">
                            <div style="background-color: #3b82f6; height: 100%; border-radius: 9999px; width: {{ $project->completion_percentage }}%; transition: width 0.3s ease;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 2rem 0;">
                <i class="fas fa-folder-open" style="color: #9ca3af; font-size: 3rem; margin-bottom: 1rem;"></i>
                <p style="color: #6b7280; margin: 0 0 1rem 0;">No projects found.</p>
                @can('create', App\Models\Project::class)
                    <a href="{{ route('projects.create') }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-plus"></i>
                        Create Your First Project
                    </a>
                @endcan
            </div>
        @endif
    </div>
</div>

<style>
@media (min-width: 768px) {
    .welcome-icon {
        display: block !important;
    }
}

/* Mobile optimizations */
@media (max-width: 640px) {
    .card {
        margin-bottom: 1rem;
    }
    
    .grid {
        gap: 1rem;
    }
    
    /* Stack stats vertically on very small screens */
    .stats-card {
        min-width: 100%;
    }
    
    /* Reduce padding on mobile */
    .card > div {
        padding: 1rem !important;
    }
    
    /* Make text smaller on mobile */
    .welcome-section h1 {
        font-size: 1.5rem !important;
    }
    
    .welcome-section p {
        font-size: 1rem !important;
    }
}

@media (max-width: 768px) {
    /* Tablet optimizations */
    .grid-cols-4 {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Task Status Chart
    const ctx = document.getElementById('taskStatusChart').getContext('2d');
    const taskStatusData = @json($taskStatusData);
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Backlog', 'In Progress', 'Review', 'Done'],
            datasets: [{
                data: [
                    taskStatusData.backlog || 0,
                    taskStatusData.in_progress || 0,
                    taskStatusData.review || 0,
                    taskStatusData.done || 0
                ],
                backgroundColor: [
                    '#6B7280',
                    '#3B82F6',
                    '#8B5CF6',
                    '#10B981'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
});
</script>
@endpush