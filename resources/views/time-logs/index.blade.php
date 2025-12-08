@extends('layouts.app')

@section('page-title', 'Time Tracker')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Time Tracker</h1>
            <p class="text-gray-600 mt-1">Track and manage your time entries</p>
        </div>
        <div class="flex items-center space-x-3">
            @can('view user performance')
            <a href="{{ route('user-performance.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-chart-bar mr-2"></i>
                User Performance
            </a>
            @endcan
            @can('manage holidays')
            <a href="{{ route('holidays.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                <i class="fas fa-calendar-alt mr-2"></i>
                Holidays
            </a>
            @endcan
        </div>
    </div>

    <!-- Monthly Target Progress -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-semibold text-gray-900">
                {{ now()->format('M-Y') }} Target to Achieve
            </h3>
            <span class="text-sm font-medium text-gray-600">
                {{ number_format($achievedHours, 2) }} / {{ $monthlyTargetHours }} hours
            </span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-3">
            <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full transition-all duration-500" 
                 style="width: {{ min(($achievedHours / max($monthlyTargetHours, 1)) * 100, 100) }}%"></div>
        </div>
        <div class="mt-2 flex items-center justify-between text-sm">
            <span class="text-gray-600">
                {{ $monthlyTargetHours - $achievedHours > 0 ? number_format($monthlyTargetHours - $achievedHours, 2) . ' hours remaining' : 'Target achieved!' }}
            </span>
            <span class="font-medium {{ $achievedHours >= $monthlyTargetHours ? 'text-green-600' : 'text-orange-600' }}">
                {{ number_format(min(($achievedHours / max($monthlyTargetHours, 1)) * 100, 100), 1) }}%
            </span>
        </div>
    </div>

    <!-- TimeCard Suggestion Box -->
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <i class="fas fa-lightbulb text-green-600 text-xl"></i>
            </div>
            <div class="ml-3 flex-1">
                <h3 class="text-sm font-medium text-green-800">TimeCard Suggestion</h3>
                <div class="mt-2 text-sm text-green-700">
                    <p>Kernel Tracker thinks that you may like to add timecards for the following tasks:</p>
                    <ul class="list-disc list-inside mt-2 space-y-1">
                        <li>Remember to log time for tasks you worked on today</li>
                        <li>Review your weekly timecard entries for accuracy</li>
                        <li>Ensure all project hours are properly documented</li>
                    </ul>
                </div>
            </div>
            <button type="button" class="flex-shrink-0 ml-3 text-green-600 hover:text-green-800">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" action="{{ route('time-logs.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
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
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Project</label>
                <select name="project_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    View
                </button>
                <a href="{{ route('time-logs.index') }}" 
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>



    <!-- Time Logs Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Time Entries</h3>
                <p class="text-sm text-gray-600 mt-1">
                    Showing {{ $timeLogs->firstItem() ?? 0 }} to {{ $timeLogs->lastItem() ?? 0 }} of {{ $timeLogs->total() }} entries
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Total Hours</p>
                <p class="text-2xl font-bold text-blue-600">{{ $totalHours }}.{{ str_pad($totalMinutesRemainder, 2, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
        
        @if($timeLogs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Project
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Client Name
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Task No.
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Task Title
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Task Description
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Task Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Hours
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Edit
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($timeLogs as $timeLog)
                            <tr x-data="{ 
                                editing: false, 
                                date: '{{ $timeLog->start_time->format('Y-m-d') }}',
                                hours: '{{ number_format($timeLog->duration / 60, 2) }}',
                                description: '{{ addslashes($timeLog->description ?? '') }}',
                                originalData: {
                                    date: '{{ $timeLog->start_time->format('Y-m-d') }}',
                                    hours: '{{ number_format($timeLog->duration / 60, 2) }}',
                                    description: '{{ addslashes($timeLog->description ?? '') }}'
                                },
                                cancelEdit() {
                                    this.date = this.originalData.date;
                                    this.hours = this.originalData.hours;
                                    this.description = this.originalData.description;
                                    this.editing = false;
                                }
                            }" 
                            class="hover:bg-gray-50 transition-colors"
                            :class="{ 'bg-blue-50': editing }">
                                
                                <!-- Project Column -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $timeLog->task->project->color ?? '#3B82F6' }}"></div>
                                        <span class="text-sm font-medium text-gray-900">{{ $timeLog->task->project->name }}</span>
                                    </div>
                                </td>
                                
                                <!-- Client Name Column -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900">{{ $timeLog->task->project->creator->name ?? 'N/A' }}</span>
                                </td>
                                
                                <!-- Task No Column -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-mono text-gray-600">#{{ $timeLog->task->id }}</span>
                                </td>
                                
                                <!-- Task Title Column -->
                                <td class="px-6 py-4">
                                    <a href="{{ route('tasks.show', $timeLog->task) }}" 
                                       class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                        {{ Str::limit($timeLog->task->title, 40) }}
                                    </a>
                                </td>
                                
                                <!-- Task Description Column -->
                                <td class="px-6 py-4">
                                    <div x-show="!editing">
                                        <span class="text-sm text-gray-600">
                                            {{ $timeLog->description ? Str::limit($timeLog->description, 50) : '-' }}
                                        </span>
                                    </div>
                                    <div x-show="editing" x-cloak>
                                        <textarea x-model="description"
                                                  rows="2"
                                                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                  placeholder="Description"></textarea>
                                    </div>
                                </td>
                                
                                <!-- Task Date Column -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div x-show="!editing">
                                        <span class="text-sm text-gray-900">{{ $timeLog->start_time->format('m/d/Y') }}</span>
                                    </div>
                                    <div x-show="editing" x-cloak>
                                        <input type="date" 
                                               x-model="date"
                                               class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </td>
                                
                                <!-- Hours Column -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div x-show="!editing">
                                        <span class="text-sm font-medium text-gray-900">{{ number_format($timeLog->duration / 60, 2) }}</span>
                                    </div>
                                    <div x-show="editing" x-cloak>
                                        <input type="text" 
                                               x-model="hours"
                                               pattern="[0-9]+(\.[0-9]{1,2})?"
                                               placeholder="1.00"
                                               class="w-24 px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                               oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                                    </div>
                                </td>
                                
                                <!-- Actions Column -->
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <!-- Edit Mode Actions -->
                                        <template x-if="editing">
                                            <div class="flex items-center space-x-2">
                                                <!-- Save Button -->
                                                <form method="POST" 
                                                      action="{{ route('tasks.timecards.update', [$timeLog->task, $timeLog]) }}"
                                                      @submit.prevent="
                                                        if (!date || !hours || !description) {
                                                            alert('Please fill in all fields');
                                                            return;
                                                        }
                                                        if (parseFloat(hours) <= 0 || parseFloat(hours) > 24) {
                                                            alert('Hours must be between 0.01 and 24');
                                                            return;
                                                        }
                                                        $el.submit();
                                                      ">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="date" :value="date">
                                                    <input type="hidden" name="hours" :value="hours">
                                                    <input type="hidden" name="description" :value="description">
                                                    <button type="submit" 
                                                            class="text-green-600 hover:text-green-700 p-1" 
                                                            title="Save">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                
                                                <!-- Cancel Button -->
                                                <button @click="cancelEdit()" 
                                                        class="text-gray-600 hover:text-gray-700 p-1" 
                                                        title="Cancel">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </template>
                                        
                                        <!-- View Mode Actions -->
                                        <template x-if="!editing">
                                            <button @click="editing = true" 
                                                    class="text-blue-600 hover:text-blue-800 transition-colors" 
                                                    title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </template>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $timeLogs->appends(request()->query())->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <i class="fas fa-clock text-gray-400 text-5xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No time entries found</h3>
                <p class="text-gray-600">
                    @if(request()->hasAny(['start_date', 'end_date', 'project_id']))
                        No time entries match your current filters. Try adjusting your search criteria.
                    @else
                        Start tracking time on your tasks to see entries here.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

@endsection
