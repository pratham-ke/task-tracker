@extends('layouts.app')

@section('page-title', 'Time Tracker')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Time Tracker</h1>
            <p class="text-gray-600">Track time spent on tasks</p>
        </div>
        <a href="{{ route('time-logs.report') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
            <i class="fas fa-chart-bar mr-2"></i>
            View Reports
        </a>
    </div>

    <!-- Current Timer -->
    @if($runningTimeLog)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                    <div>
                        <h3 class="font-semibold text-blue-900">Currently Tracking</h3>
                        <p class="text-blue-700">{{ $runningTimeLog->task->title }}</p>
                        <p class="text-sm text-blue-600">{{ $runningTimeLog->task->project->name }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-blue-900" id="currentTimer">
                        {{ $runningTimeLog->start_time->diffForHumans(null, true) }}
                    </div>
                    <form action="{{ route('time-logs.stop', $runningTimeLog) }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" 
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                            <i class="fas fa-stop mr-2"></i>
                            Stop Timer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Start New Timer -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Start Time Tracking</h2>
        
        <!-- Project Filter -->
        <div class="mb-4">
            <select id="projectFilter" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Projects</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Available Tasks -->
        @if($tasks->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($tasks as $task)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 task-card" 
                         data-project-id="{{ $task->project_id }}">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 rounded-full" style="background-color: {{ $task->project->color }}"></div>
                                <span class="text-sm text-gray-600">{{ $task->project->name }}</span>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $task->priority_color }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </div>
                        <h4 class="font-medium text-gray-900 mb-2">{{ $task->title }}</h4>
                        @if($task->description)
                            <p class="text-sm text-gray-600 mb-3">{{ Str::limit($task->description, 80) }}</p>
                        @endif
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                @if($task->assignee)
                                    <img src="{{ $task->assignee->avatar_url }}" 
                                         alt="{{ $task->assignee->name }}" 
                                         class="w-5 h-5 rounded-full">
                                    <span>{{ $task->assignee->name }}</span>
                                @else
                                    <span>Unassigned</span>
                                @endif
                            </div>
                            <form action="{{ route('time-logs.start', $task) }}" method="POST" class="start-timer-form">
                                @csrf
                                <button type="submit" 
                                        class="px-3 py-1 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors duration-200"
                                        {{ $runningTimeLog ? 'disabled' : '' }}>
                                    <i class="fas fa-play mr-1"></i>
                                    Start
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-tasks text-gray-400 text-3xl mb-4"></i>
                <p class="text-gray-500">No available tasks to track time for.</p>
            </div>
        @endif
    </div>

    <!-- Recent Time Logs -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Recent Time Logs</h2>
        </div>
        <div class="p-6">
            @if($recentTimeLogs->count() > 0)
                <div class="space-y-4">
                    @foreach($recentTimeLogs as $timeLog)
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 rounded-full" style="background-color: {{ $timeLog->task->project->color }}"></div>
                                <div>
                                    <h4 class="font-medium text-gray-900">{{ $timeLog->task->title }}</h4>
                                    <p class="text-sm text-gray-600">{{ $timeLog->task->project->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $timeLog->start_time->format('M j, Y g:i A') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-gray-900">{{ $timeLog->formatted_duration }}</div>
                                @if($timeLog->description)
                                    <p class="text-sm text-gray-600">{{ $timeLog->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-clock text-gray-400 text-3xl mb-4"></i>
                    <p class="text-gray-500">No time logs yet. Start tracking time on your tasks!</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Project filter functionality
    const projectFilter = document.getElementById('projectFilter');
    const taskCards = document.querySelectorAll('.task-card');
    
    projectFilter.addEventListener('change', function() {
        const selectedProjectId = this.value;
        
        taskCards.forEach(card => {
            const cardProjectId = card.dataset.projectId;
            
            if (!selectedProjectId || cardProjectId === selectedProjectId) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
    
    // Timer update for running time log
    @if($runningTimeLog)
        const startTime = new Date('{{ $runningTimeLog->start_time->toISOString() }}');
        const timerElement = document.getElementById('currentTimer');
        
        function updateTimer() {
            const now = new Date();
            const diff = now - startTime;
            
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            timerElement.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }
        
        updateTimer();
        setInterval(updateTimer, 1000);
    @endif
    
    // Handle timer start forms
    const startTimerForms = document.querySelectorAll('.start-timer-form');
    startTimerForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error starting timer: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error starting timer');
            });
        });
    });
});
</script>
@endpush