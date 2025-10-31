@extends('layouts.app')

@section('page-title', 'Reports')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Reports & Analytics</h1>
            <p class="text-gray-600">Track performance and project insights</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-download mr-2"></i>
                    Export Reports
                    <i class="fas fa-chevron-down ml-2"></i>
                </button>
                <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                    <a href="{{ route('reports.export', ['type' => 'tasks', 'format' => 'pdf']) }}" 
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-file-pdf mr-2"></i>
                        Tasks Report (PDF)
                    </a>
                    <a href="{{ route('reports.export', ['type' => 'projects', 'format' => 'pdf']) }}" 
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-file-pdf mr-2"></i>
                        Projects Report (PDF)
                    </a>
                    <a href="{{ route('reports.export', ['type' => 'time_logs', 'format' => 'pdf']) }}" 
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-file-pdf mr-2"></i>
                        Time Logs Report (PDF)
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Overview Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg p-6 shadow-sm">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-folder text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Projects</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalProjects }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-sm">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-tasks text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Tasks</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalTasks }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-sm">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-users text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Team Members</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-sm">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Time Logged</p>
                    <p class="text-2xl font-bold text-gray-900">{{ floor($totalTimeLogged / 60) }}h</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Task Status Distribution -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Task Status Distribution</h3>
            <div class="relative h-64">
                <canvas id="taskStatusChart"></canvas>
            </div>
        </div>

        <!-- Priority Distribution -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Task Priority Distribution</h3>
            <div class="relative h-64">
                <canvas id="priorityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Project Completion -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Project Completion Status</h3>
        @if($projectData->count() > 0)
            <div class="space-y-4">
                @foreach($projectData as $project)
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900">{{ $project['name'] }}</h4>
                            <div class="flex items-center space-x-4 text-sm text-gray-600 mt-1">
                                <span>{{ $project['completed_tasks'] }}/{{ $project['total_tasks'] }} tasks completed</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-32">
                                <div class="bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $project['completion'] }}%"></div>
                                </div>
                            </div>
                            <span class="text-sm font-medium text-gray-900 w-12 text-right">{{ $project['completion'] }}%</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-chart-bar text-gray-400 text-3xl mb-4"></i>
                <p class="text-gray-500">No project data available.</p>
            </div>
        @endif
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Recent Task Activity</h3>
        </div>
        <div class="p-6">
            @if($recentTasks->count() > 0)
                <div class="space-y-4">
                    @foreach($recentTasks as $task)
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 rounded-full" style="background-color: {{ $task->project->color }}"></div>
                                <div>
                                    <h4 class="font-medium text-gray-900">
                                        <a href="{{ route('tasks.show', $task) }}" class="hover:text-blue-600">
                                            {{ $task->title }}
                                        </a>
                                    </h4>
                                    <p class="text-sm text-gray-600">{{ $task->project->name }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                @if($task->assignee)
                                    <div class="flex items-center space-x-2">
                                        <img src="{{ $task->assignee->avatar_url }}" 
                                             alt="{{ $task->assignee->name }}" 
                                             class="w-6 h-6 rounded-full">
                                        <span class="text-sm text-gray-600">{{ $task->assignee->name }}</span>
                                    </div>
                                @endif
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $task->status_color }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                                <span class="text-sm text-gray-500">{{ $task->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-history text-gray-400 text-3xl mb-4"></i>
                    <p class="text-gray-500">No recent activity.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Task Status Chart
    const taskStatusCtx = document.getElementById('taskStatusChart').getContext('2d');
    const taskStatusData = @json($taskStatusData);
    
    new Chart(taskStatusCtx, {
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

    // Priority Chart
    const priorityCtx = document.getElementById('priorityChart').getContext('2d');
    const priorityData = @json($priorityData);
    
    new Chart(priorityCtx, {
        type: 'bar',
        data: {
            labels: ['Low', 'Medium', 'Major', 'Critical'],
            datasets: [{
                label: 'Tasks',
                data: [
                    priorityData.low || 0,
                    priorityData.medium || 0,
                    priorityData.major || 0,
                    priorityData.critical || 0
                ],
                backgroundColor: [
                    '#22C55E',
                    '#EAB308',
                    '#F97316',
                    '#EF4444'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endpush