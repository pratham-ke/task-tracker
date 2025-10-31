@extends('layouts.app')

@section('page-title', 'Kanban Board')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kanban Board</h1>
            <p class="text-gray-600">Drag and drop tasks to update their status</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('tasks.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                <i class="fas fa-list mr-2"></i>
                List View
            </a>
            <a href="{{ route('tasks.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i>
                New Task
            </a>
        </div>
    </div>

    <!-- Project Filter -->
    @if($projects->count() > 1)
    <div class="bg-white rounded-lg shadow-sm p-4">
        <form method="GET" class="flex items-center space-x-4">
            <label class="text-sm font-medium text-gray-700">Filter by Project:</label>
            <select name="project_id" onchange="this.form.submit()" 
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Projects</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>
    @endif

    <!-- Kanban Board -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="kanban-board">
        <!-- Backlog Column -->
        <div class="bg-gray-50 rounded-lg p-4" data-status="backlog">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-800 flex items-center">
                    <div class="w-3 h-3 bg-gray-400 rounded-full mr-2"></div>
                    Backlog
                    <span class="ml-2 bg-gray-200 text-gray-700 text-xs px-2 py-1 rounded-full">
                        {{ $tasks->get('backlog', collect())->count() }}
                    </span>
                </h3>
            </div>
            <div class="space-y-3 min-h-[200px]" id="backlog-tasks">
                @foreach($tasks->get('backlog', collect()) as $task)
                    @include('tasks.partials.kanban-card', ['task' => $task])
                @endforeach
            </div>
        </div>

        <!-- In Progress Column -->
        <div class="bg-blue-50 rounded-lg p-4" data-status="in_progress">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-800 flex items-center">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                    In Progress
                    <span class="ml-2 bg-blue-200 text-blue-700 text-xs px-2 py-1 rounded-full">
                        {{ $tasks->get('in_progress', collect())->count() }}
                    </span>
                </h3>
            </div>
            <div class="space-y-3 min-h-[200px]" id="in_progress-tasks">
                @foreach($tasks->get('in_progress', collect()) as $task)
                    @include('tasks.partials.kanban-card', ['task' => $task])
                @endforeach
            </div>
        </div>

        <!-- Review Column -->
        <div class="bg-purple-50 rounded-lg p-4" data-status="review">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-800 flex items-center">
                    <div class="w-3 h-3 bg-purple-500 rounded-full mr-2"></div>
                    Review
                    <span class="ml-2 bg-purple-200 text-purple-700 text-xs px-2 py-1 rounded-full">
                        {{ $tasks->get('review', collect())->count() }}
                    </span>
                </h3>
            </div>
            <div class="space-y-3 min-h-[200px]" id="review-tasks">
                @foreach($tasks->get('review', collect()) as $task)
                    @include('tasks.partials.kanban-card', ['task' => $task])
                @endforeach
            </div>
        </div>

        <!-- Done Column -->
        <div class="bg-green-50 rounded-lg p-4" data-status="done">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-800 flex items-center">
                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                    Done
                    <span class="ml-2 bg-green-200 text-green-700 text-xs px-2 py-1 rounded-full">
                        {{ $tasks->get('done', collect())->count() }}
                    </span>
                </h3>
            </div>
            <div class="space-y-3 min-h-[200px]" id="done-tasks">
                @foreach($tasks->get('done', collect()) as $task)
                    @include('tasks.partials.kanban-card', ['task' => $task])
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
        <div class="loading-spinner w-6 h-6 border-2 border-blue-500 border-t-transparent rounded-full"></div>
        <span class="text-gray-700">Updating task...</span>
    </div>
</div>
@endsection

@push('styles')
<style>
.kanban-card {
    transition: all 0.3s ease;
    cursor: move;
}

.kanban-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.kanban-card.dragging {
    opacity: 0.5;
    transform: rotate(5deg);
}

.drop-zone {
    border: 2px dashed #3b82f6;
    background-color: rgba(59, 130, 246, 0.1);
}

.sortable-ghost {
    opacity: 0.4;
}

.sortable-chosen {
    transform: scale(1.05);
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const columns = ['backlog', 'in_progress', 'review', 'done'];
    
    columns.forEach(status => {
        const container = document.getElementById(status + '-tasks');
        if (container) {
            new Sortable(container, {
                group: 'kanban',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                onEnd: function(evt) {
                    const taskId = evt.item.dataset.taskId;
                    const newStatus = evt.to.closest('[data-status]').dataset.status;
                    const oldStatus = evt.from.closest('[data-status]').dataset.status;
                    
                    if (newStatus !== oldStatus) {
                        updateTaskStatus(taskId, newStatus, evt.item, evt.from);
                    }
                }
            });
        }
    });
    
    function updateTaskStatus(taskId, newStatus, taskElement, oldContainer) {
        const loadingOverlay = document.getElementById('loading-overlay');
        loadingOverlay.classList.remove('hidden');
        
        fetch(`/tasks/${taskId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                status: newStatus
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the status badge in the card
                const statusBadge = taskElement.querySelector('.status-badge');
                if (statusBadge) {
                    statusBadge.className = `status-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${data.status_color}`;
                    statusBadge.textContent = newStatus.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                }
                
                // Update column counts
                updateColumnCounts();
                
                // Show success message
                showToast(data.message, 'success');
            } else {
                // Revert the move
                oldContainer.appendChild(taskElement);
                showToast('Failed to update task status', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Revert the move
            oldContainer.appendChild(taskElement);
            showToast('An error occurred while updating the task', 'error');
        })
        .finally(() => {
            loadingOverlay.classList.add('hidden');
        });
    }
    
    function updateColumnCounts() {
        columns.forEach(status => {
            const container = document.getElementById(status + '-tasks');
            const countBadge = document.querySelector(`[data-status="${status}"] .ml-2`);
            if (container && countBadge) {
                const count = container.children.length;
                countBadge.textContent = count;
            }
        });
    }
    
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg text-white shadow-xl transform transition-all duration-300 translate-x-full ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        }`;
        
        toast.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-3"></i>
                <span class="font-medium">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-x-full');
        }, 100);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (document.body.contains(toast)) {
                toast.classList.add('translate-x-full');
                setTimeout(() => {
                    if (document.body.contains(toast)) {
                        document.body.removeChild(toast);
                    }
                }, 300);
            }
        }, 5000);
    }
});
</script>
@endpush