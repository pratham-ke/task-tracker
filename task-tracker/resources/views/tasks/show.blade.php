@extends('layouts.app')

@section('page-title', 'Task Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('tasks.index') }}" 
               class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h1>
                <div class="flex items-center space-x-4 mt-1">
                    <span class="text-sm text-gray-500">Task #{{ $task->id }}</span>
                    <span class="text-sm text-gray-500">•</span>
                    <div class="flex items-center">
                        <div class="w-2 h-2 rounded-full mr-2" style="background-color: {{ $task->project->color }}"></div>
                        <a href="{{ route('projects.show', $task->project) }}" class="text-sm text-blue-600 hover:text-blue-700">
                            {{ $task->project->name }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            @can('update', $task)
                <a href="{{ route('tasks.edit', $task) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Task
                </a>
            @endcan
            @can('delete', $task)
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" 
                      onsubmit="return confirm('Are you sure you want to delete this task?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <i class="fas fa-trash mr-2"></i>
                        Delete
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Task Details -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Task Details</h3>
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $task->priority_color }}">
                            {{ ucfirst($task->priority) }} Priority
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $task->status_color }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </div>
                </div>
                
                @if($task->description)
                    <div class="prose max-w-none">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $task->description }}</p>
                    </div>
                @else
                    <p class="text-gray-500 italic">No description provided.</p>
                @endif
            </div>

            <!-- Comments Section -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Comments ({{ $task->comments->count() }})
                </h3>

                <!-- Add Comment Form -->
                @can('view', $task)
                <form method="POST" action="{{ route('tasks.comments.store', $task) }}" class="mb-6">
                    @csrf
                    <div class="flex space-x-3">
                        <img src="{{ auth()->user()->avatar_url }}" 
                             alt="{{ auth()->user()->name }}" 
                             class="w-8 h-8 rounded-full">
                        <div class="flex-1">
                            <textarea name="comment" rows="3" 
                                      placeholder="Add a comment..." 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      required></textarea>
                            <div class="mt-2 flex justify-end">
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    <i class="fas fa-comment mr-2"></i>
                                    Add Comment
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                @endcan

                <!-- Comments List -->
                <div class="space-y-4">
                    @forelse($task->comments as $comment)
                        <div class="flex space-x-3">
                            <img src="{{ $comment->user->avatar_url }}" 
                                 alt="{{ $comment->user->name }}" 
                                 class="w-8 h-8 rounded-full">
                            <div class="flex-1">
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-900">{{ $comment->user->name }}</span>
                                        <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $comment->comment }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">No comments yet. Be the first to comment!</p>
                    @endforelse
                </div>
            </div>

            <!-- Time Logs -->
            @if($task->timeLogs->count() > 0)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Time Logs ({{ $task->timeLogs->count() }})
                </h3>
                <div class="space-y-3">
                    @foreach($task->timeLogs as $timeLog)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $timeLog->user->avatar_url }}" 
                                     alt="{{ $timeLog->user->name }}" 
                                     class="w-6 h-6 rounded-full">
                                <div>
                                    <span class="text-sm font-medium text-gray-900">{{ $timeLog->user->name }}</span>
                                    <span class="text-sm text-gray-500 ml-2">
                                        {{ $timeLog->start_time->format('M j, Y g:i A') }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-sm font-medium text-gray-900">
                                {{ floor($timeLog->duration / 60) }}h {{ $timeLog->duration % 60 }}m
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Task Info -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Task Information</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Assigned To</label>
                        <div class="mt-1">
                            @if($task->assignee)
                                <div class="flex items-center space-x-2">
                                    <img src="{{ $task->assignee->avatar_url }}" 
                                         alt="{{ $task->assignee->name }}" 
                                         class="w-6 h-6 rounded-full">
                                    <span class="text-sm text-gray-900">{{ $task->assignee->name }}</span>
                                </div>
                            @else
                                <span class="text-sm text-gray-500">Unassigned</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Created By</label>
                        <div class="mt-1">
                            <div class="flex items-center space-x-2">
                                <img src="{{ $task->creator->avatar_url }}" 
                                     alt="{{ $task->creator->name }}" 
                                     class="w-6 h-6 rounded-full">
                                <span class="text-sm text-gray-900">{{ $task->creator->name }}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Due Date</label>
                        <div class="mt-1">
                            @if($task->due_date)
                                <span class="text-sm {{ $task->due_date->isPast() && $task->status !== 'done' ? 'text-red-600 font-medium' : 'text-gray-900' }}">
                                    {{ $task->due_date->format('M j, Y') }}
                                    @if($task->due_date->isPast() && $task->status !== 'done')
                                        <span class="text-red-500">(Overdue)</span>
                                    @endif
                                </span>
                            @else
                                <span class="text-sm text-gray-500">No due date</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Estimated Time</label>
                        <div class="mt-1">
                            <span class="text-sm text-gray-900">{{ $task->formatted_estimated_time }}</span>
                        </div>
                    </div>

                    @if($task->actual_time > 0)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Actual Time</label>
                        <div class="mt-1">
                            <span class="text-sm text-gray-900">{{ $task->formatted_actual_time }}</span>
                        </div>
                    </div>
                    @endif

                    <div>
                        <label class="text-sm font-medium text-gray-500">Created</label>
                        <div class="mt-1">
                            <span class="text-sm text-gray-900">{{ $task->created_at->format('M j, Y g:i A') }}</span>
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-500">Last Updated</label>
                        <div class="mt-1">
                            <span class="text-sm text-gray-900">{{ $task->updated_at->format('M j, Y g:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    @can('update', $task)
                        @livewire('task-status-updater', ['task' => $task])
                    @endcan
                    
                    <a href="{{ route('time-logs.start', $task) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-play mr-2"></i>
                        Start Timer
                    </a>
                    
                    <a href="{{ route('tasks.kanban', ['project_id' => $task->project_id]) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        <i class="fas fa-columns mr-2"></i>
                        View in Kanban
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection