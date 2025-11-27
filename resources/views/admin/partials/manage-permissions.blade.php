<div class="space-y-6">
    <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Permission Management</h3>
        <p class="text-sm text-gray-600 mb-6">Assign or revoke specific permissions for users. Note: Role-based permissions are automatically applied.</p>
    </div>

    <!-- Permission Assignment Form -->
    <div class="bg-gray-50 rounded-lg p-6">
        <h4 class="text-md font-semibold text-gray-900 mb-4">Assign Permission to User</h4>
        
        <form action="{{ route('admin.permissions.assign') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            
            <div>
                <label for="assign_user_id" class="block text-sm font-medium text-gray-700 mb-2">Select User</label>
                <select name="user_id" id="assign_user_id" required 
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Choose user...</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label for="assign_permission" class="block text-sm font-medium text-gray-700 mb-2">Select Permission</label>
                <select name="permission" id="assign_permission" required 
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Choose permission...</option>
                    @foreach($permissions as $category => $perms)
                        <optgroup label="{{ $category }}">
                            @foreach($perms as $permission)
                                <option value="{{ $permission->name }}">{{ ucfirst(str_replace('_', ' ', $permission->name)) }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Grant Permission
                </button>
            </div>
        </form>
    </div>

    <!-- Permission Revocation Form -->
    <div class="bg-gray-50 rounded-lg p-6">
        <h4 class="text-md font-semibold text-gray-900 mb-4">Revoke Permission from User</h4>
        
        <form action="{{ route('admin.permissions.revoke') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            
            <div>
                <label for="revoke_user_id" class="block text-sm font-medium text-gray-700 mb-2">Select User</label>
                <select name="user_id" id="revoke_user_id" required 
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Choose user...</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label for="revoke_permission" class="block text-sm font-medium text-gray-700 mb-2">Select Permission</label>
                <select name="permission" id="revoke_permission" required 
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Choose permission...</option>
                    @foreach($permissions as $category => $perms)
                        <optgroup label="{{ $category }}">
                            @foreach($perms as $permission)
                                <option value="{{ $permission->name }}">{{ ucfirst(str_replace('_', ' ', $permission->name)) }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-minus mr-2"></i>
                    Revoke Permission
                </button>
            </div>
        </form>
    </div>

    <!-- Current User Permissions Overview -->
    <div>
        <h4 class="text-md font-semibold text-gray-900 mb-4">User Permissions Overview</h4>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($users as $user)
                <div class="bg-white border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center mb-3">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full mr-3">
                        <div>
                            <h5 class="font-semibold text-gray-900">{{ $user->name }}</h5>
                            <p class="text-xs text-gray-500">
                                @foreach($user->roles as $role)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ ucfirst($role->name) }}
                                    </span>
                                @endforeach
                            </p>
                        </div>
                    </div>
                    
                    @if($user->permissions->count() > 0)
                        <div class="space-y-1">
                            <p class="text-xs font-medium text-gray-700 mb-2">Direct Permissions:</p>
                            @foreach($user->permissions as $permission)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-green-100 text-green-800 mr-1 mb-1">
                                    {{ ucfirst(str_replace('_', ' ', $permission->name)) }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-gray-500 italic">No direct permissions assigned</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Role Permissions Reference -->
    <div>
        <h4 class="text-md font-semibold text-gray-900 mb-4">Role Permissions Reference</h4>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($roles as $role)
                <div class="bg-white border border-gray-200 rounded-lg p-4">
                    <h5 class="font-semibold text-gray-900 mb-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            {{ ucfirst($role->name) }}
                        </span>
                    </h5>
                    
                    <div class="space-y-1">
                        @foreach($role->permissions as $permission)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-700 mr-1 mb-1">
                                {{ ucfirst(str_replace('_', ' ', $permission->name)) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
