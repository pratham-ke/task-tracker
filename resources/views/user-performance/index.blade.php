@extends('layouts.app')

@section('page-title', 'User Time Performance')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">User Time Performance</h1>
            <p class="text-gray-600 mt-1">Analyze user time tracking performance and productivity</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('time-logs.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-clock mr-2"></i>
                Time Tracker
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" action="{{ route('user-performance.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Select User *</label>
                <select name="user_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Choose User</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $userId == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">From Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">To Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Project</label>
                <select name="project_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    View Report
                </button>
            </div>
        </form>
    </div>

    @if($selectedUser && $statistics)
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Hours</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $statistics['total_hours'] }}.{{ str_pad($statistics['total_minutes'], 2, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-clock text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Entries</p>
                    <p class="text-3xl font-bold text-green-600">{{ $statistics['total_entries'] }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-list text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Working Days</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $statistics['working_days'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Expected: {{ $statistics['expected_hours'] }}h</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-calendar-check text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Achievement</p>
                    <p class="text-3xl font-bold {{ $statistics['achievement_percentage'] >= 100 ? 'text-green-600' : 'text-orange-600' }}">
                        {{ $statistics['achievement_percentage'] }}%
                    </p>
                </div>
                <div class="p-3 {{ $statistics['achievement_percentage'] >= 100 ? 'bg-green-100' : 'bg-orange-100' }} rounded-full">
                    <i class="fas fa-chart-line {{ $statistics['achievement_percentage'] >= 100 ? 'text-green-600' : 'text-orange-600' }} text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Breakdown -->
    @if($statistics['project_breakdown']->count() > 0)
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Project-wise Breakdown</h3>
        <div class="space-y-3">
            @foreach($statistics['project_breakdown'] as $item)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="w-3 h-3 rounded-full mr-3" style="background-color: {{ $item['project']->color ?? '#3B82F6' }}"></div>
                    <span class="font-medium text-gray-900">{{ $item['project']->name }}</span>
                </div>
                <span class="text-sm font-semibold text-gray-700">{{ $item['hours'] }}h {{ $item['minutes'] }}m</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Time Logs Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Detailed Time Entries</h3>
            <p class="text-sm text-gray-600 mt-1">
                Showing {{ $timeLogs->firstItem() ?? 0 }} to {{ $timeLogs->lastItem() ?? 0 }} of {{ $timeLogs->total() }} entries
            </p>
        </div>
        
        @if($timeLogs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Project</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($timeLogs as $timeLog)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $timeLog->start_time->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $timeLog->task->project->color ?? '#3B82F6' }}"></div>
                                        <span class="text-sm font-medium text-gray-900">{{ $timeLog->task->project->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('tasks.show', $timeLog->task) }}" 
                                       class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                        {{ Str::limit($timeLog->task->title, 40) }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">
                                        {{ $timeLog->description ? Str::limit($timeLog->description, 50) : '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900">{{ number_format($timeLog->duration / 60, 2) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $timeLogs->appends(request()->query())->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No time entries found</h3>
                <p class="text-gray-600">No time entries match the selected criteria.</p>
            </div>
        @endif
    </div>
    @else
    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
        <i class="fas fa-user-clock text-gray-400 text-5xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Select a User</h3>
        <p class="text-gray-600">Choose a user from the filter above to view their time performance report.</p>
    </div>
    @endif
</div>
@endsection
