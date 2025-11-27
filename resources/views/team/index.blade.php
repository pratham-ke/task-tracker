@extends('layouts.app')

@section('page-title', 'Team')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Team Members</h1>
            <p class="text-gray-600">Manage your team and view member performance</p>
        </div>
        @can('manageTeam', App\Models\User::class)
            <a href="{{ route('admin.settings') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Add Team Member
            </a>
        @endcan
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-64">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search team members..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <select name="role" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="project_id" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                <i class="fas fa-search mr-2"></i>
                Filter
            </button>
            @if(request()->hasAny(['search', 'role', 'project_id']))
                <a href="{{ route('team.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Team Members Grid -->
    @if($teamMembers->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($teamMembers as $member)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="p-6">
                        <!-- Member Header -->
                        <div class="flex items-center space-x-4 mb-4">
                            <img src="{{ $member->avatar_url }}" 
                                 alt="{{ $member->name }}" 
                                 class="w-16 h-16 rounded-full">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">
                                    <a href="{{ route('team.show', $member) }}" class="hover:text-blue-600">
                                        {{ $member->name }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-600">{{ $member->email }}</p>
                                <div class="flex items-center mt-1">
                                    @foreach($member->roles as $role)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 mr-1">
                                            {{ ucfirst($role->name) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Member Bio -->
                        @if($member->bio)
                            <p class="text-sm text-gray-600 mb-4">{{ Str::limit($member->bio, 100) }}</p>
                        @endif

                        <!-- Member Stats -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="text-center">
                                <div class="text-lg font-bold text-gray-900">{{ $member->assignedTasks->count() }}</div>
                                <div class="text-xs text-gray-600">Total Tasks</div>
                            </div>
                            <div class="text-center">
                                <div class="text-lg font-bold text-green-600">{{ $member->assignedTasks->where('status', 'done')->count() }}</div>
                                <div class="text-xs text-gray-600">Completed</div>
                            </div>
                        </div>

                        <!-- Projects -->
                        <div class="mb-4">
                            <div class="text-sm font-medium text-gray-700 mb-2">Projects ({{ $member->projects->count() }})</div>
                            <div class="flex flex-wrap gap-1">
                                @foreach($member->projects->take(3) as $project)
                                    <div class="flex items-center space-x-1 bg-gray-100 rounded-full px-2 py-1">
                                        <div class="w-2 h-2 rounded-full" style="background-color: {{ $project->color }}"></div>
                                        <span class="text-xs text-gray-700">{{ $project->name }}</span>
                                    </div>
                                @endforeach
                                @if($member->projects->count() > 3)
                                    <span class="text-xs text-gray-500 px-2 py-1">+{{ $member->projects->count() - 3 }} more</span>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                <i class="fas fa-clock"></i>
                                <span>Active {{ $member->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('profile.show', $member) }}" 
                                   class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                    View Profile
                                </a>
                                @can('manageTeam', App\Models\User::class)
                                    @if($member->id !== auth()->id())
                                        <form action="{{ route('team.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to remove this team member?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $teamMembers->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <i class="fas fa-users text-gray-400 text-4xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No team members found</h3>
            <p class="text-gray-600 mb-6">
                @if(request()->hasAny(['search', 'role', 'project_id']))
                    No team members match your current filters.
                @else
                    No team members available.
                @endif
            </p>
            @if(request()->hasAny(['search', 'role', 'project_id']))
                <a href="{{ route('team.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    Clear Filters
                </a>
            @endif
        </div>
    @endif
</div>
@endsection