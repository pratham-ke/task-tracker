<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Permission Audit Log</h3>
            <p class="text-sm text-gray-600">Track all permission and role changes</p>
        </div>
        <a href="{{ route('admin.audit') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-download mr-2"></i>
            View Full Log
        </a>
    </div>

    <!-- Recent Audit Entries (Preview) -->
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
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
                    @php
                        $recentAudits = \App\Models\PermissionAudit::with(['user', 'changedBy'])
                            ->latest()
                            ->take(10)
                            ->get();
                    @endphp
                    
                    @forelse($recentAudits as $audit)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $audit->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img src="{{ $audit->user->avatar_url }}" alt="{{ $audit->user->name }}" class="w-8 h-8 rounded-full mr-2">
                                    <span class="text-sm text-gray-900">{{ $audit->user->name }}</span>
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
                                {{ $audit->role_or_permission ? ucfirst(str_replace('_', ' ', $audit->role_or_permission)) : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $audit->changedBy->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $audit->description ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-history text-3xl mb-2"></i>
                                <p>No audit entries yet</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-sm text-gray-600 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
        <strong>Note:</strong> This shows the 10 most recent audit entries. Click "View Full Log" to see complete history with pagination and filtering options.
    </div>
</div>
