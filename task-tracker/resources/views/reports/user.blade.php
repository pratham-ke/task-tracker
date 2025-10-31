@extends('layouts.app')

@section('page-title', 'User Report')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('reports.index') }}" 
               class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="flex items-center space-x-3">
                <img src="{{ $user->avatar_url }}" 
                     alt="{{ $user->name }}" 
                     class="w-12 h-12 rounded-full border-2 border-gray-200">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }} Report</h1>
                    <p class="text-gray-600">Performance analytics and activity summary</p>
                </div>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('reports.export', ['type' => 'user', 'user_id' => $user->id, 'format' => 'pdf']) }}" 
               class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                <i class="fas fa-file-pdf mr-2"></i>
                Export PDF
            </a>
            <a href="{{ route('team.show', $user) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-user mr-2"></i>
                View Profile
            </a>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Tasks</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['total_tasks'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-tasks text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Completed Tasks</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['completed_tasks'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $stats['total_tasks'] > 0 ? round(($stats['completed_tasks'] / $stats['total_tasks']) * 100, 1) : 0 }}% completion rate
                    </p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Time Logged</p>
                    <p class="text-3xl font-bold text-purple-600">
                        {{ floor($stats['total_time_logged'] / 60) }}h
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $stats['total_time_logged'] % 60 }}m additional
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-clock text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">In Progress</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['in_progress_tasks'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-spinner text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Overdue Tasks</p>
                    <p class="text-3xl font-bold text-red-600">{{ $stats['overdue_tasks'] }}</p>
                </div>
                <div class="p-3 bg-red-100 rounded-full">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Active Projects</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $stats['projects_count'] }}</p>
                </div>
                <div class="p-3 bg-indigo-100 rounded-full">
                    <i class="fas fa-folder text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Performance Chart -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">6-Month Performance Trend</h3>
        <div class="relative h-80">
            <canvas id="performanceChart"></canvas>
        </div>
    </div>

    <!-- Project Breakdown -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Project Breakdown</h3>
        @if($projectBreakdown->count() > 0)
            <div class="space-y-4">
                @foreach($projectBreakdown as $breakdown)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-4 h-4 rounded-full" style="background-color: {{ $breakdown['project']->color }}"></div>
                                <h4 class="font-medium text-gray-900">
                                    <a href="{{ route('projects.show', $breakdown['project']) }}" class="hover:text-blue-600">
                                        {{ $breakdown['project']->name }}
                                    </a>
                                </h4>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $breakdown['project']->status === 'active' ? 'bg-green-100 text-green-800' : 
                                   ($breakdown['project']->status === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ ucfirst($breakdown['project']->status) }}
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="text-center p-3 bg-gray-50 rounded-lg">
                                <div class="text-2xl font-bold text-gray-900">{{ $breakdown['total_tasks'] }}</div>
                                <div class="text-sm text-gray-500">Total Tasks</div>
                            </div>
                            <div class="text-center p-3 bg-green-50 rounded-lg">
                                <div class="text-2xl font-bold text-green-600">{{ $breakdown['completed_tasks'] }}</div>
                                <div class="text-sm text-gray-500">Completed</div>
                            </div>
                            <div class="text-center p-3 bg-purple-50 rounded-lg">
                                <div class="text-2xl font-bold text-purple-600">
                                    {{ floor($breakdown['time_logged'] / 60) }}h {{ $breakdown['time_logged'] % 60 }}m
                                </div>
                                <div class="text-sm text-gray-500">Time Logged</div>
                            </div>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="mt-4">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm text-gray-600">Completion Rate</span>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $breakdown['total_tasks'] > 0 ? round(($breakdown['completed_tasks'] / $breakdown['total_tasks']) * 100, 1) : 0 }}%
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                                     style="width: {{ $breakdown['total_tasks'] > 0 ? round(($breakdown['completed_tasks'] / $breakdown['total_tasks']) * 100, 1) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">User is not assigned to any projects.</p>
        @endif
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Tasks</h3>
        @if($user->assignedTasks->take(10)->count() > 0)
            <div class="space-y-3">
                @foreach($user->assignedTasks->take(10) as $task)
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $task->priority_color }}">
                                    {{ ucfirst($task->priority) }}
                                </span>
                                <h4 class="text-sm font-medium text-gray-900">
                                    <a href="{{ route('tasks.show', $task) }}" class="hover:text-blue-600">
                                        {{ $task->title }}
                                    </a>
                                </h4>
                            </div>
                            <div class="flex items-center space-x-4 mt-1">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 rounded-full mr-2" style="background-color: {{ $task->project->color }}"></div>
                                    <span class="text-xs text-gray-500">{{ $task->project->name }}</span>
                                </div>
                                @if($task->due_date)
                                    <span class="text-xs text-gray-500">
                                        Due {{ $task->due_date->format('M j') }}
                                    </span>
                                @endif
                                <span class="text-xs text-gray-500">
                                    Updated {{ $task->updated_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $task->status_color }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">No tasks assigned to this user.</p>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Performance Chart
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const monthlyData = @json($monthlyData);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: monthlyData.map(item => item.month),
            datasets: [
                {
                    label: 'Tasks Assigned',
                    data: monthlyData.map(item => item.tasks_assigned),
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Tasks Completed',
                    data: monthlyData.map(item => item.tasks_completed),
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Hours Logged',
                    data: monthlyData.map(item => Math.round(item.time_logged / 60)),
                    borderColor: '#8B5CF6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Tasks'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Hours'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        afterLabel: function(context) {
                            if (context.datasetIndex === 2) {
                                return 'Hours logged';
                            }
                            return '';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection