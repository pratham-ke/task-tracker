@extends('layouts.app')

@section('page-title', 'Time Tracker')

@section('content')
<div class="space-y-6">
    <!-- Redirect Notice -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
        <i class="fas fa-info-circle text-blue-600 text-3xl mb-3"></i>
        <h2 class="text-xl font-semibold text-blue-900 mb-2">Time Tracker Has Been Upgraded!</h2>
        <p class="text-blue-700 mb-4">
            The Time Logs Report has been integrated into the new modern Time Tracker interface.
        </p>
        <a href="{{ route('time-logs.index') }}" 
           class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
            <i class="fas fa-arrow-right mr-2"></i>
            Go to Time Tracker
        </a>
    </div>

    <!-- Legacy Header for Reference -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Time Logs Report (Legacy)</h1>
            <p class="text-gray-600">This page has been replaced with the new Time Tracker</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('time-logs.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                <i class="fas fa-clock mr-2"></i>
                Time Tracker
            </a>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Entries</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $timeLogs->total() }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-list text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Hours</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalHours }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $totalMinutes }}m additional</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-clock text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Average per Day</p>
                    <p class="text-3xl font-bold text-purple-600">
                        {{ $timeLogs->count() > 0 ? round(($totalHours * 60 + $totalMinutes) / max(1, now()->parse($startDate)->diffInDays(now()->parse($endDate)) + 1) / 60, 1) : 0 }}h
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            @if(auth()->user()->hasRole('admin'))
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
                <select name="user_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Users</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Project</label>
                <select name="project_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <i class="fas fa-filter mr-2"></i>
                    Apply Filters
                </button>
            </div>
        </form>
    </div>

    <!-- Time Logs Table -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Time Log Entries</h3>
        </div>
        
        @if($timeLogs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date & Time
                            </th>
                            @if(auth()->user()->hasRole('admin'))
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                User
                            </th>
                            @endif
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Task
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Project
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Duration
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($timeLogs as $timeLog)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $timeLog->start_time->format('M j, Y') }}</div>
                                    <div class="text-sm text-gray-500">{{ $timeLog->start_time->format('g:i A') }}</div>
                                </td>
                                @if(auth()->user()->hasRole('admin'))
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="{{ $timeLog->user->avatar_url }}" 
                                             alt="{{ $timeLog->user->name }}" 
                                             class="w-8 h-8 rounded-full mr-3">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $timeLog->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $timeLog->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                @endif
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        <a href="{{ route('tasks.show', $timeLog->task) }}" class="hover:text-blue-600">
                                            {{ $timeLog->task->title }}
                                        </a>
                                    </div>
                                    @if($timeLog->description)
                                        <div class="text-sm text-gray-500 mt-1">{{ Str::limit($timeLog->description, 60) }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 rounded-full mr-2" style="background-color: {{ $timeLog->task->project->color }}"></div>
                                        <span class="text-sm text-gray-900">{{ $timeLog->task->project->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $timeLog->formatted_duration }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($timeLog->is_running)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <div class="w-2 h-2 bg-green-400 rounded-full mr-1 animate-pulse"></div>
                                            Running
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Completed
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $timeLogs->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <i class="fas fa-clock text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No time logs found</h3>
                <p class="text-gray-600 mb-6">
                    @if(request()->hasAny(['start_date', 'end_date', 'user_id', 'project_id']))
                        No time logs match your current filters.
                    @else
                        Start tracking time on your tasks to see reports here.
                    @endif
                </p>
                @if(request()->hasAny(['start_date', 'end_date', 'user_id', 'project_id']))
                    <a href="{{ route('time-logs.report') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        Clear Filters
                    </a>
                @else
                    <a href="{{ route('time-logs.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-play mr-2"></i>
                        Start Time Tracking
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection