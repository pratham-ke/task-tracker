@extends('layouts.app')

@section('page-title', 'Audit Log')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Permission Audit Log</h1>
            <p class="text-gray-600">Complete history of all permission and role changes</p>
        </div>
        <a href="{{ route('admin.settings') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Settings
        </a>
    </div>

    <!-- Audit Log Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date/Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User Affected</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role/Permission</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Changed By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($audits as $audit)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $audit->created_at->format('M d, Y H:i:s') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img src="{{ $audit->user->avatar_url }}" alt="{{ $audit->user->name }}" class="w-8 h-8 rounded-full mr-2">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $audit->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $audit->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $actionColors = [
                                        'role_assigned' => 'bg-blue-100 text-blue-800',
                                        'role_removed' => 'bg-red-100 text-red-800',
                                        'permission_granted' => 'bg-green-100 text-green-800',
                                        'permission_revoked' => 'bg-orange-100 text-orange-800',
                                        'user_created' => 'bg-purple-100 text-purple-800',
                                        'user_updated' => 'bg-yellow-100 text-yellow-800',
                                        'user_deleted' => 'bg-red-100 text-red-800',
                                    ];
                                    $colorClass = $actionColors[$audit->action] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $audit->action)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($audit->role_or_permission)
                                    <code class="px-2 py-1 bg-gray-100 rounded text-xs">
                                        {{ $audit->role_or_permission }}
                                    </code>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img src="{{ $audit->changedBy->avatar_url }}" alt="{{ $audit->changedBy->name }}" class="w-6 h-6 rounded-full mr-2">
                                    <span class="text-sm text-gray-900">{{ $audit->changedBy->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $audit->description ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-history text-4xl mb-3 text-gray-400"></i>
                                <p class="text-lg font-medium">No audit entries found</p>
                                <p class="text-sm">Permission changes will appear here</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($audits->hasPages())
        <div class="mt-6">
            {{ $audits->links() }}
        </div>
    @endif
</div>
@endsection
