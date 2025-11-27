@extends('layouts.app')

@section('page-title', 'Admin Settings')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Admin Settings</h1>
            <p class="text-gray-600">Manage users, roles, and permissions</p>
        </div>
    </div>

    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow-sm" x-data="{ tab: 'users' }">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <button @click="tab = 'users'" 
                        :class="tab === 'users' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    <i class="fas fa-users mr-2"></i>
                    Manage Users
                </button>
                
                @can('managePermissions', App\Models\User::class)
                    <button @click="tab = 'permissions'" 
                            :class="tab === 'permissions' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Manage Permissions
                    </button>
                    
                    <button @click="tab = 'audit'" 
                            :class="tab === 'audit' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                        <i class="fas fa-history mr-2"></i>
                        Audit Log
                    </button>
                @endcan
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            <!-- Manage Users Tab -->
            <div x-show="tab === 'users'" x-transition>
                @include('admin.partials.manage-users')
            </div>

            <!-- Manage Permissions Tab -->
            @can('managePermissions', App\Models\User::class)
                <div x-show="tab === 'permissions'" x-transition>
                    @include('admin.partials.manage-permissions')
                </div>

                <!-- Audit Log Tab -->
                <div x-show="tab === 'audit'" x-transition>
                    @include('admin.partials.audit-log')
                </div>
            @endcan
        </div>
    </div>
</div>
@endsection