@extends('layouts.app')

@section('page-title', 'Projects')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Projects</h1>
            <p class="text-gray-600">Manage and track your projects</p>
        </div>
        @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i>
                New Project
            </a>
        @endcan
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-64">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search projects..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="on_hold" {{ request('status') === 'on_hold' ? 'selected' : '' }}>On Hold</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                <i class="fas fa-search mr-2"></i>
                Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('projects.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Projects Grid -->
    @if($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="p-6">
                        <!-- Project Header -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 rounded-full" style="background-color: {{ $project->color }}"></div>
                                <h3 class="font-semibold text-gray-900">
                                    <a href="{{ route('projects.show', $project) }}" class="hover:text-blue-600">
                                        {{ $project->name }}
                                    </a>
                                </h3>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $project->status === 'active' ? 'bg-green-100 text-green-800' : 
                                   ($project->status === 'completed' ? 'bg-blue-100 text-blue-800' : 
                                   ($project->status === 'on_hold' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                            </span>
                        </div>

                        <!-- Project Description -->
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                            {{ $project->description ?: 'No description provided.' }}
                        </p>

                        <!-- Project Stats -->
                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <span>{{ $project->tasks->count() }} tasks</span>
                            <span>{{ $project->users->count() }} members</span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-600">Progress</span>
                                <span class="font-medium">{{ $project->completion_percentage }}%</span>
                            </div>
                            <div class="bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                                     style="width: {{ $project->completion_percentage }}%"></div>
                            </div>
                        </div>

                        <!-- Team Avatars -->
                        <div class="flex items-center justify-between">
                            <div class="flex -space-x-2">
                                @foreach($project->users->take(4) as $user)
                                    <img src="{{ $user->avatar_url }}" 
                                         alt="{{ $user->name }}" 
                                         title="{{ $user->name }}"
                                         class="w-8 h-8 rounded-full border-2 border-white">
                                @endforeach
                                @if($project->users->count() > 4)
                                    <div class="w-8 h-8 rounded-full bg-gray-300 border-2 border-white flex items-center justify-center text-xs font-medium text-gray-600">
                                        +{{ $project->users->count() - 4 }}
                                    </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('projects.show', $project) }}" 
                                   class="text-blue-600 hover:text-blue-700" title="View Project">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('update', $project)
                                    <a href="{{ route('projects.edit', $project) }}" 
                                       class="text-gray-600 hover:text-gray-700" title="Edit Project">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endcan
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="mt-4 pt-4 border-t border-gray-200 text-xs text-gray-500">
                            <div class="flex items-center justify-between">
                                <span>Started: {{ $project->start_date->format('M j, Y') }}</span>
                                @if($project->end_date)
                                    <span>Due: {{ $project->end_date->format('M j, Y') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <i class="fas fa-folder-open text-gray-400 text-4xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No projects found</h3>
            <p class="text-gray-600 mb-6">
                @if(request()->hasAny(['search', 'status']))
                    No projects match your current filters.
                @else
                    Get started by creating your first project.
                @endif
            </p>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('projects.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    Clear Filters
                </a>
            @else
                @can('create', App\Models\Project::class)
                    <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Create Project
                    </a>
                @endcan
            @endif
        </div>
    @endif
</div>
@endsection