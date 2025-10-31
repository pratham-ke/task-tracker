@extends('layouts.app')

@section('page-title', 'Project Report')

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
                <div class="w-4 h-4 rounded-full" style="background-color: {{ $project->color }}"></div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $project->name }} Report</h1>
                    <p class="text-gray-600">Detailed project analytics and performance metrics</p>
                </div>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('reports.export', ['type' => 'projects', 'project_id' => $project->id, 'format' => 'pdf']) }}" 
               class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                <i class="fas fa-file-pdf mr-2"></i>
                Export PDF
            </a>
            <a href="{{ route('projects.show', $project) }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-eye mr-2"></i>
                View Project
            </a>
        </div>
    </div>

    <!-- Project Overview -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Project Overview</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">{{ $stats['total_tasks'] }}</div>
                <div class="text-sm text-gray-500">Total Tasks</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600">{{ $stats['completed_tasks'] }}</div>
                <div class="text-sm text-gray-500">Completed</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-yellow-600">{{ $stats['in_progress_tasks'] }}</div>
                <div class="text-sm text-gray-500">In Progress</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-red-600">{{ $stats['overdue_tasks'] }}</div>
                <div class="text-sm text-gray-500">Overdue</div>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="mt-6">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Project Completion</span>
                <span class="text-sm font-medium text-gray-700">{{ $project->completion_percentage }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-blue-600 h-3 rounded-full transition-all duration-300" 
                     style="width: {{ $project->completion_percentage }}%"></div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Task Status Distribution -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Task Status Distribution</h3>
            <div class="relative h-64">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Priority Distribution -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Priority Distribution</h3>
            <div class="relative h-64">
                <canvas id="priorityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Time Tracking -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Time Tracking</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">
                    {{ floor($stats['total_estimated_time'] / 60) }}h {{ $stats['total_estimated_time'] % 60 }}m
                </div>
                <div class="text-sm text-gray-600">Total Estimated</div>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">
                    {{ floor($stats['total_actual_time'] / 60) }}h {{ $stats['total_actual_time'] % 60 }}m
                </div>
                <div class="text-sm text-gray-600">Total Actual</div>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">
                    @if($stats['total_estimated_time'] > 0)
                        {{ round(($stats['total_actual_time'] / $stats['total_estimated_time']) * 100, 1) }}%
                    @else
                        N/A
                    @endif
                </div>
                <div class="text-sm text-gray-600">Accuracy</div>
            </div>
        </div>
    </div>

    <!-- Team Performance -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Team Performance</h3>
        @if($teamPerformance->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Team Member
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Tasks
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Completed
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Completion Rate
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Performance
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($teamPerformance as $performance)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="{{ $performance['user']->avatar_url }}" 
                                             alt="{{ $performance['user']->name }}" 
                                             class="w-8 h-8 rounded-full mr-3">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                <a href="{{ route('team.show', $performance['user']) }}" class="hover:text-blue-600">
                                                    {{ $performance['user']->name }}
                                                </a>
                                            </div>
                                            <div class="text-sm text-gray-500">{{ $performance['user']->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $performance['total_tasks'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $performance['completed_tasks'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $performance['completion_rate'] }}%
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                            <div class="bg-blue-600 h-2 rounded-full" 
                                                 style="width: {{ $performance['completion_rate'] }}%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600">{{ $performance['completion_rate'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-8">No team members assigned to this project.</p>
        @endif
    </div>

    <!-- Project Details -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Project Details</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="text-sm font-medium text-gray-500 mb-2">Description</h4>
                <p class="text-sm text-gray-900">{{ $project->description ?: 'No description provided.' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500 mb-2">Timeline</h4>
                <div class="space-y-1">
                    <p class="text-sm text-gray-900">
                        <span class="font-medium">Start:</span> {{ $project->start_date->format('M j, Y') }}
                    </p>
                    @if($project->end_date)
                        <p class="text-sm text-gray-900">
                            <span class="font-medium">End:</span> {{ $project->end_date->format('M j, Y') }}
                        </p>
                    @endif
                    <p class="text-sm text-gray-900">
                        <span class="font-medium">Created:</span> {{ $project->created_at->format('M j, Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusData = @json($statusDistribution);
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Backlog', 'In Progress', 'Review', 'Done'],
            datasets: [{
                data: [
                    statusData.backlog || 0,
                    statusData.in_progress || 0,
                    statusData.review || 0,
                    statusData.done || 0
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

    // Priority Distribution Chart
    const priorityCtx = document.getElementById('priorityChart').getContext('2d');
    const priorityData = @json($priorityDistribution);
    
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
                    '#10B981',
                    '#F59E0B',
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
@endsection