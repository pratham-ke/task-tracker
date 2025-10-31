<div class="kanban-card bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move" 
     data-task-id="{{ $task->id }}">
    <!-- Task Header -->
    <div class="flex items-start justify-between mb-3">
        <div class="flex-1 min-w-0">
            <h4 class="text-sm font-medium text-gray-900 truncate">
                <a href="{{ route('tasks.show', $task) }}" class="hover:text-blue-600">
                    {{ $task->title }}
                </a>
            </h4>
            @if($task->description)
                <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                    {{ Str::limit($task->description, 80) }}
                </p>
            @endif
        </div>
        <div class="ml-2 flex-shrink-0">
            <span class="status-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $task->status_color }}">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>
    </div>

    <!-- Task Meta -->
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center space-x-2">
            <!-- Priority Badge -->
            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $task->priority_color }}">
                {{ ucfirst($task->priority) }}
            </span>
            
            <!-- Project Indicator -->
            <div class="flex items-center">
                <div class="w-2 h-2 rounded-full mr-1" style="background-color: {{ $task->project->color }}"></div>
                <span class="text-xs text-gray-500 truncate max-w-[80px]">{{ $task->project->name }}</span>
            </div>
        </div>
        
        <!-- Task ID -->
        <span class="text-xs text-gray-400">#{{ $task->id }}</span>
    </div>

    <!-- Assignee and Due Date -->
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            @if($task->assignee)
                <img src="{{ $task->assignee->avatar_url }}" 
                     alt="{{ $task->assignee->name }}" 
                     class="w-6 h-6 rounded-full border border-gray-200"
                     title="{{ $task->assignee->name }}">
            @else
                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center">
                    <i class="fas fa-user text-gray-400 text-xs"></i>
                </div>
            @endif
        </div>
        
        @if($task->due_date)
            <div class="flex items-center text-xs {{ $task->due_date->isPast() && $task->status !== 'done' ? 'text-red-600' : 'text-gray-500' }}">
                <i class="fas fa-calendar-alt mr-1"></i>
                <span>{{ $task->due_date->format('M j') }}</span>
            </div>
        @endif
    </div>

    <!-- Task Actions (on hover) -->
    <div class="task-actions mt-3 pt-3 border-t border-gray-100 opacity-0 transition-opacity duration-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                @if($task->estimated_time)
                    <span class="text-xs text-gray-500 flex items-center">
                        <i class="fas fa-clock mr-1"></i>
                        {{ $task->formatted_estimated_time }}
                    </span>
                @endif
                
                @if($task->comments_count > 0)
                    <span class="text-xs text-gray-500 flex items-center">
                        <i class="fas fa-comment mr-1"></i>
                        {{ $task->comments_count }}
                    </span>
                @endif
            </div>
            
            <div class="flex items-center space-x-1">
                <a href="{{ route('tasks.show', $task) }}" 
                   class="text-blue-600 hover:text-blue-700 text-xs p-1" 
                   title="View Task">
                    <i class="fas fa-eye"></i>
                </a>
                @can('update', $task)
                    <a href="{{ route('tasks.edit', $task) }}" 
                       class="text-gray-600 hover:text-gray-700 text-xs p-1" 
                       title="Edit Task">
                        <i class="fas fa-edit"></i>
                    </a>
                @endcan
            </div>
        </div>
    </div>
</div>

<style>
.kanban-card:hover .task-actions {
    opacity: 1;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>