@extends('layouts.app')

@section('page-title', 'Create Task')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Modern Header Section -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-plus-circle text-indigo-600 mr-3"></i>
                    Create New Task
                </h1>
                <p class="text-gray-600 mt-2">Add a new task to your project and assign team members</p>
            </div>
            <a href="{{ route('tasks.index') }}" 
               class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all duration-200 shadow-sm">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Tasks
            </a>
        </div>
    </div>

    <!-- Modern Form Card -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <!-- Card Header with Gradient -->
        <div class="px-8 py-6 bg-gradient-to-r from-indigo-600 to-purple-600">
            <h2 class="text-xl font-semibold text-white flex items-center">
                <i class="fas fa-tasks mr-3"></i>
                Task Information
            </h2>
            <p class="text-indigo-100 text-sm mt-1">Fill in the details below to create a new task</p>
        </div>

        <form action="{{ route('tasks.store') }}" method="POST" class="p-8 space-y-8">
            @csrf

            <!-- Task Title -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-900 mb-2">
                    Task Title <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       value="{{ old('title') }}"
                       class="w-full px-4 py-3 text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-all duration-200 @error('title') border-red-500 bg-red-50 @enderror"
                       placeholder="Enter a descriptive task title"
                       required>
                @error('title')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
                <p class="mt-2 text-xs text-gray-500">Choose a clear and concise title for your task</p>
            </div>

            <!-- Task Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">
                    Description
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="5"
                          class="w-full px-4 py-3 text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-all duration-200 @error('description') border-red-500 bg-red-50 @enderror"
                          placeholder="Provide detailed information about the task, requirements, and expected outcomes...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ $message }}
                    </p>
                @enderror
                <p class="mt-2 text-xs text-gray-500">Add any relevant details, requirements, or acceptance criteria</p>
            </div>

            <!-- Project and Assignee -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <label for="project_id" class="block text-sm font-semibold text-gray-900 mb-2">
                        <i class="fas fa-folder text-indigo-600 mr-2"></i>
                        Project <span class="text-red-500">*</span>
                    </label>
                    <select id="project_id" 
                            name="project_id" 
                            class="w-full px-4 py-3 text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-all duration-200 @error('project_id') border-red-500 bg-red-50 @enderror"
                            required>
                        <option value="">Select a project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" 
                                    {{ (old('project_id', $selectedProject) == $project->id) ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="assigned_to" class="block text-sm font-semibold text-gray-900 mb-2">
                        <i class="fas fa-user text-purple-600 mr-2"></i>
                        Assign To
                    </label>
                    <select id="assigned_to" 
                            name="assigned_to" 
                            class="w-full px-4 py-3 text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-all duration-200 @error('assigned_to') border-red-500 bg-red-50 @enderror">
                        <option value="">Unassigned</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->roles->first()?->name ?? 'No role' }})
                            </option>
                        @endforeach
                    </select>
                    @error('assigned_to')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Priority and Status -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <label for="priority" class="block text-sm font-semibold text-gray-900 mb-2">
                        <i class="fas fa-flag text-orange-600 mr-2"></i>
                        Priority <span class="text-red-500">*</span>
                    </label>
                    <select id="priority" 
                            name="priority" 
                            class="w-full px-4 py-3 text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-all duration-200 @error('priority') border-red-500 bg-red-50 @enderror"
                            required>
                        <option value="low" {{ old('priority', 'medium') === 'low' ? 'selected' : '' }}>🟢 Low</option>
                        <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                        <option value="major" {{ old('priority') === 'major' ? 'selected' : '' }}>🟠 Major</option>
                        <option value="critical" {{ old('priority') === 'critical' ? 'selected' : '' }}>🔴 Critical</option>
                    </select>
                    @error('priority')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">
                        <i class="fas fa-tasks text-blue-600 mr-2"></i>
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select id="status" 
                            name="status" 
                            class="w-full px-4 py-3 text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-all duration-200 @error('status') border-red-500 bg-red-50 @enderror"
                            required>
                        <option value="backlog" {{ old('status', 'backlog') === 'backlog' ? 'selected' : '' }}>📋 Backlog</option>
                        <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>⚡ In Progress</option>
                        <option value="review" {{ old('status') === 'review' ? 'selected' : '' }}>👀 Review</option>
                        <option value="done" {{ old('status') === 'done' ? 'selected' : '' }}>✅ Done</option>
                    </select>
                    @error('status')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Estimated Time and Due Date -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <label for="estimated_time" class="block text-sm font-semibold text-gray-900 mb-2">
                        <i class="fas fa-clock text-green-600 mr-2"></i>
                        Estimated Time (minutes)
                    </label>
                    <input type="number" 
                           id="estimated_time" 
                           name="estimated_time" 
                           value="{{ old('estimated_time') }}"
                           min="1"
                           class="w-full px-4 py-3 text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-all duration-200 @error('estimated_time') border-red-500 bg-red-50 @enderror"
                           placeholder="e.g., 120 for 2 hours">
                    @error('estimated_time')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">Enter time in minutes (60 = 1 hour)</p>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-semibold text-gray-900 mb-2">
                        <i class="fas fa-calendar text-red-600 mr-2"></i>
                        Due Date
                    </label>
                    <input type="date" 
                           id="due_date" 
                           name="due_date" 
                           value="{{ old('due_date') }}"
                           min="{{ now()->format('Y-m-d') }}"
                           class="w-full px-4 py-3 text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-all duration-200 @error('due_date') border-red-500 bg-red-50 @enderror">
                    @error('due_date')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">Select a target completion date</p>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-8 border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    Fields marked with <span class="text-red-500">*</span> are required
                </p>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('tasks.index') }}" 
                       class="px-6 py-3 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200 font-medium">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium">
                        <i class="fas fa-save mr-2"></i>
                        Create Task
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection