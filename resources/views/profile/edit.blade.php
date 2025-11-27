@extends('layouts.app')

@section('page-title', 'My Profile')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
            <p class="text-gray-600">Manage your account settings and preferences</p>
        </div>
    </div>

    <!-- Profile Content with Tabs -->
    <div class="bg-white rounded-lg shadow-sm" x-data="{ tab: 'profile' }">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                <button @click="tab = 'profile'" 
                        :class="tab === 'profile' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    <i class="fas fa-user mr-2"></i>
                    Profile Information
                </button>
                
                <button @click="tab = 'avatar'" 
                        :class="tab === 'avatar' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    <i class="fas fa-image mr-2"></i>
                    Avatar
                </button>
                
                <button @click="tab = 'password'" 
                        :class="tab === 'password' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    <i class="fas fa-lock mr-2"></i>
                    Change Password
                </button>
                
                <button @click="tab = 'danger'" 
                        :class="tab === 'danger' ? 'border-red-500 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Danger Zone
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            <!-- Profile Information Tab -->
            <div x-show="tab === 'profile'" x-transition>
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Avatar Tab -->
            <div x-show="tab === 'avatar'" x-transition>
                <div class="max-w-2xl">
                    @include('profile.partials.update-avatar-form')
                </div>
            </div>

            <!-- Change Password Tab -->
            <div x-show="tab === 'password'" x-transition>
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Danger Zone Tab -->
            <div x-show="tab === 'danger'" x-transition>
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
