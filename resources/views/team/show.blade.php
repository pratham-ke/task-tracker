@extends('layouts.app')

@section('page-title', 'Team Member Profile')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('team.index') }}" 
               class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="flex items-center space-x-4">
                <img src="{{ $user->avatar_url }}" 
                     alt="{{ $user->name }}" 
                     class="w-16 h-16 rounded-full border-4 border-white shadow-lg">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <div class="flex items-center space-x-4 mt-1">
                        <span class="text-sm text-gray-500">{{ $user->email }}</span>
                        @if($user->roles->isNotEmpty())
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $user->roles->first()->name }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            @if(auth()->user()->hasRole('admin') && $user->id !== auth()->id())
                <button class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-envelope mr-2"></i>
                    Send Message
                </button>
            @endif
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Tasks</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_tasks'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-tasks text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Completed</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['completed_tasks'] }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">In Progress</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['in_progress_tasks'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-spinner text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Overdue</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['overdue_tasks'] }}</p>
                </div>
                <div class="p-3 bg-red-100 rounded-full">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Recent Tasks -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Tasks</h3>
                @if($recentTasks->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentTasks as $task)
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $task->priority_color }}">
                                            {{ ucfirst($task->priority) }}
                                        </span>
                                        <h4 class="text-sm font-medium text-gray-900">
                                            <a href="{{ route('tasks.show', $task) }}" class="hover:text-blue-600">
                                                {{ $task->title }}
                                            </a>
                                        </h4>
                                    </div>
                                    <div class="flex items-center space-x-4 mt-2">
                                        <div class="flex items-center">
                                            <div class="w-2 h-2 rounded-full mr-2" style="background-color: {{ $task->project->color }}"></div>
                                            <span class="text-sm text-gray-500">{{ $task->project->name }}</span>
                                        </div>
                                        @if($task->due_date)
                                            <span class="text-sm text-gray-500">
                                                Due {{ $task->due_date->format('M j') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $task->status_color }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No recent tasks found.</p>
                @endif
            </div>

            <!-- Projects -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Projects ({{ $user->projects->count() }})
                </h3>
                @if($user->projects->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($user->projects as $project)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $project->color }}"></div>
                                        <h4 class="font-medium text-gray-900">
                                            <a href="{{ route('projects.show', $project) }}" class="hover:text-blue-600">
                                                {{ $project->name }}
                                            </a>
                                        </h4>
                                    </div>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                        {{ $project->status === 'active' ? 'bg-green-100 text-green-800' : 
                                           ($project->status === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">{{ Str::limit($project->description, 100) }}</p>
                                <div class="flex items-center justify-between text-sm text-gray-500">
                                    <span>{{ $project->tasks->count() }} tasks</span>
                                    <span>{{ $project->completion_percentage }}% complete</span>
                                </div>
                                <div class="mt-2 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $project->completion_percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">Not assigned to any projects.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- User Info -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">User Information</h3>
                <div class="space-y-4">
                    @if($user->bio)
                        <div>
                            <label class="text-sm font-medium text-gray-500">Bio</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->bio }}</p>
                        </div>
                    @endif

                    @if($user->phone)
                        <div>
                            <label class="text-sm font-medium text-gray-500">Phone</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->phone }}</p>
                        </div>
                    @endif

                    <div>
                        <label class="text-sm font-medium text-gray-500">Member Since</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('M j, Y') }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Last Active</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->updated_at->diffForHumans() }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Status</label>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Stats -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">This Month</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Hours Logged</span>
                        <span class="text-sm font-medium text-gray-900">{{ $monthlyHours }}h</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Tasks Completed</span>
                        <span class="text-sm font-medium text-gray-900">
                            {{ $user->assignedTasks->where('status', 'done')->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])->count() }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Projects Active</span>
                        <span class="text-sm font-medium text-gray-900">
                            {{ $user->projects->where('status', 'active')->count() }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            @if(auth()->user()->hasRole('admin') || auth()->id() === $user->id)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    @if(auth()->id() === $user->id)
                        <a href="{{ route('profile.edit') }}" 
                           class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-edit mr-2"></i>
                            Edit Profile
                        </a>
                    @endif
                    
                    <a href="{{ route('reports.user', $user) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        <i class="fas fa-chart-bar mr-2"></i>
                        View Reports
                    </a>
                    
                    <a href="{{ route('tasks.index', ['assigned_to' => $user->id]) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-tasks mr-2"></i>
                        View All Tasks
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection