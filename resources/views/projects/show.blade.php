@extends('layouts.app')

@section('page-title', $project->name)

@section('content')
<div class="space-y-6">
    <!-- Project Header -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-4 h-4 rounded-full" style="background-color: {{ $project->color }}"></div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $project->name }}</h1>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                    {{ $project->status === 'active' ? 'bg-green-100 text-green-800' : 
                       ($project->status === 'completed' ? 'bg-blue-100 text-blue-800' : 
                       ($project->status === 'on_hold' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                </span>
            </div>
            <div class="flex items-center space-x-3">
                @can('update', $project)
                    <a href="{{ route('projects.edit', $project) }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Project
                    </a>
                @endcan
                <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>
                    Add Task
                </a>
            </div>
        </div>

        @if($project->description)
            <p class="text-gray-600 mb-6">{{ $project->description }}</p>
        @endif

        <!-- Project Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $taskStats['total'] }}</div>
                <div class="text-sm text-gray-600">Total Tasks</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $taskStats['done'] }}</div>
                <div class="text-sm text-gray-600">Completed</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $taskStats['in_progress'] }}</div>
                <div class="text-sm text-gray-600">In Progress</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $taskStats['backlog'] }}</div>
                <div class="text-sm text-gray-600">Backlog</div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="mb-6">
            <div class="flex items-center justify-between text-sm mb-2">
                <span class="font-medium text-gray-700">Project Progress</span>
                <span class="font-bold text-gray-900">{{ $project->completion_percentage }}%</span>
            </div>
            <div class="bg-gray-200 rounded-full h-3">
                <div class="bg-blue-600 h-3 rounded-full transition-all duration-300" 
                     style="width: {{ $project->completion_percentage }}%"></div>
            </div>
        </div>

        <!-- Project Details -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
            <div>
                <span class="font-medium text-gray-700">Start Date:</span>
                <span class="text-gray-900">{{ $project->start_date->format('M j, Y') }}</span>
            </div>
            @if($project->end_date)
                <div>
                    <span class="font-medium text-gray-700">End Date:</span>
                    <span class="text-gray-900">{{ $project->end_date->format('M j, Y') }}</span>
                </div>
            @endif
            <div>
                <span class="font-medium text-gray-700">Created by:</span>
                <span class="text-gray-900">{{ $project->creator->name }}</span>
            </div>
        </div>
    </div>

    <!-- Team Members -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Team Members ({{ $project->users->count() }})</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($project->users as $user)
                <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg">
                    <img src="{{ $user->avatar_url }}" 
                         alt="{{ $user->name }}" 
                         class="w-10 h-10 rounded-full">
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">
                            <a href="{{ route('team.show', $user) }}" class="hover:text-blue-600">
                                {{ $user->name }}
                            </a>
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $user->roles->first()?->name ? ucfirst($user->roles->first()->name) : 'No role' }}
                        </div>
                    </div>
                    <div class="text-right text-sm text-gray-500">
                        {{ $project->tasks->where('assigned_to', $user->id)->count() }} tasks
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Tasks -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Tasks</h2>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('tasks.kanban', ['project_id' => $project->id]) }}" 
                       class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        <i class="fas fa-columns mr-1"></i>
                        Kanban View
                    </a>
                    <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}" 
                       class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        View All Tasks
                    </a>
                </div>
            </div>
        </div>

        <div class="p-6">
            @if($project->tasks->count() > 0)
                <!-- Task Status Tabs -->
                <div class="border-b border-gray-200 mb-6">
                    <nav class="-mb-px flex space-x-8">
                        <button class="task-tab-btn border-b-2 border-blue-500 py-2 px-1 text-sm font-medium text-blue-600" 
                                data-status="all">
                            All ({{ $project->tasks->count() }})
                        </button>
                        <button class="task-tab-btn border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" 
                                data-status="backlog">
                            Backlog ({{ $taskStats['backlog'] }})
                        </button>
                        <button class="task-tab-btn border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" 
                                data-status="in_progress">
                            In Progress ({{ $taskStats['in_progress'] }})
                        </button>
                        <button class="task-tab-btn border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" 
                                data-status="review">
                            Review ({{ $taskStats['review'] }})
                        </button>
                        <button class="task-tab-btn border-b-2 border-transparent py-2 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" 
                                data-status="done">
                            Done ({{ $taskStats['done'] }})
                        </button>
                    </nav>
                </div>

                <!-- Tasks List -->
                <div class="space-y-3">
                    @foreach($project->tasks->sortBy('order') as $task)
                        <div class="task-item flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50" 
                             data-status="{{ $task->status }}">
                            <div class="flex items-center space-x-4 flex-1">
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $task->priority_color }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900">
                                        <a href="{{ route('tasks.show', $task) }}" class="hover:text-blue-600">
                                            {{ $task->title }}
                                        </a>
                                    </h4>
                                    @if($task->description)
                                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($task->description, 100) }}</p>
                                    @endif
                                </div>
                                <div class="flex items-center space-x-3 text-sm text-gray-500">
                                    @if($task->assignee)
                                        <div class="flex items-center space-x-2">
                                            <img src="{{ $task->assignee->avatar_url }}" 
                                                 alt="{{ $task->assignee->name }}" 
                                                 class="w-6 h-6 rounded-full">
                                            <span>{{ $task->assignee->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400">Unassigned</span>
                                    @endif
                                    @if($task->due_date)
                                        <span class="{{ $task->due_date->isPast() && $task->status !== 'done' ? 'text-red-600' : '' }}">
                                            Due {{ $task->due_date->format('M j') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $task->status_color }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                                <a href="{{ route('tasks.show', $task) }}" 
                                   class="text-blue-600 hover:text-blue-700" title="View Task">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-tasks text-gray-400 text-4xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No tasks yet</h3>
                    <p class="text-gray-600 mb-6">Get started by creating your first task for this project.</p>
                    <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i>
                        Create First Task
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Task filtering
    const tabButtons = document.querySelectorAll('.task-tab-btn');
    const taskItems = document.querySelectorAll('.task-item');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const status = this.dataset.status;
            
            // Update active tab
            tabButtons.forEach(btn => {
                btn.classList.remove('border-blue-500', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            this.classList.remove('border-transparent', 'text-gray-500');
            this.classList.add('border-blue-500', 'text-blue-600');
            
            // Filter tasks
            taskItems.forEach(item => {
                if (status === 'all' || item.dataset.status === status) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endpush