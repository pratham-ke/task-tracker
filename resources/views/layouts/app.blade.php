<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Task Tracker') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
    :root {
        --sidebar-width: 16rem;
        --header-height: 4rem;
    }
        
    * {
        box-sizing: border-box;
    }
    
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        overflow-x: hidden;
        height: 100%;
        background: #f9fafb;
    }
    
    body {
        font-family: 'Inter', sans-serif;
    }
    
    .sidebar-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .card {
        background: white;
        border-radius: 0.75rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
    }
    
    .card-hover {
        transition: all 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        transition: all 0.3s ease;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        font-weight: 500;
    }
    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }
    
    .nav-item {
        transition: all 0.3s ease;
        border-radius: 8px;
        margin: 2px 0;
    }
    .nav-item:hover {
        background: rgba(255,255,255,0.1);
        transform: translateX(5px);
    }
    .nav-item.active {
        background: rgba(255,255,255,0.2);
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    /* Layout Structure */
    .app-layout {
        display: grid;
        grid-template-areas: 
            "sidebar header"
            "sidebar main";
        grid-template-columns: var(--sidebar-width) 1fr;
        grid-template-rows: var(--header-height) 1fr;
        min-height: 100vh;
        margin: 0 !important;
        padding: 0 !important;
    }

    .app-sidebar {
        grid-area: sidebar;
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-width);
        height: 100vh;
        z-index: 50;
        margin: 0 !important;
        padding: 0 !important;
        transform: translateX(0);
        transition: transform 0.3s ease;
    }

    .app-header {
        grid-area: header;
        position: fixed;
        top: 0;
        left: var(--sidebar-width);
        right: 0;
        height: var(--header-height);
        z-index: 40;
        background: white;
        border-bottom: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        margin: 0 !important;
        padding: 0 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .app-main {
        grid-area: main;
        margin: 0 !important;
        margin-top: var(--header-height);
        margin-left: var(--sidebar-width);
        min-height: calc(100vh - var(--header-height));
        background: #f9fafb;
        padding: 1.5rem;
    }

    /* Remove unwanted white gaps */
    .container, .wrapper, .page-container {
        margin: 0 !important;
        padding: 0 !important;
        max-width: 100% !important;
    }

    /* Mobile Responsive */
    @media (max-width: 1023px) {
        .app-layout {
            grid-template-areas: 
                "header"
                "main";
            grid-template-columns: 1fr;
            grid-template-rows: var(--header-height) 1fr;
        }

        .app-sidebar {
            transform: translateX(-100%);
            width: var(--sidebar-width);
        }

        .app-sidebar.mobile-open {
            transform: translateX(0);
        }

        .app-header {
            left: 0;
        }

        .app-main {
            margin-left: 0;
            margin-top: var(--header-height);
            padding: 1rem;
        }
    }

    /* Tablet Responsive */
    @media (max-width: 768px) {
        .app-main {
            padding: 0.75rem;
        }
    }

    /* Mobile Responsive */
    @media (max-width: 640px) {
        .app-main {
            padding: 0.5rem;
        }
    }

    .toast {
        animation: slideInRight 0.3s ease;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    .loading-spinner {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Sidebar Overlay */
    .sidebar-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 45;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .sidebar-overlay.active {
        opacity: 1;
        visibility: visible;
    }
</style>


    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Livewire Styles -->
    @livewireStyles
    
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div class="app-layout">
        <!-- Sidebar -->
        <aside class="app-sidebar sidebar-gradient shadow-2xl" id="sidebar">
    <div class="flex items-center justify-center h-20 bg-black bg-opacity-20 border-b border-white border-opacity-10">
        <!-- Logo Only -->
        <!-- <img src="/your-logo.png" alt="Logo" class="w-10 h-10"> -->
        <!-- Large Icon as Temporary Logo -->
        <i class="fas fa-briefcase text-white text-4xl"></i>
    </div>


            
            <nav class="flex-1 px-4 py-6 overflow-y-auto">
                <div class="space-y-1">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="nav-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt w-5 h-5 mr-3 flex-shrink-0"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                    
                    <!-- Projects -->
                    <a href="{{ route('projects.index') }}" class="nav-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                        <i class="fas fa-folder w-5 h-5 mr-3 flex-shrink-0"></i>
                        <span class="font-medium">Projects</span>
                    </a>
                    
                    <!-- Tasks -->
                    <div class="space-y-1">
                        <a href="{{ route('tasks.index') }}" class="nav-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('tasks.index') || request()->routeIs('tasks.show') || request()->routeIs('tasks.edit') ? 'active' : '' }}">
                            <i class="fas fa-list-check w-5 h-5 mr-3 flex-shrink-0"></i>
                            <span class="font-medium">Tasks</span>
                        </a>
                        <a href="{{ route('tasks.kanban') }}" class="nav-item flex items-center px-4 py-2 ml-4 text-white text-sm rounded-lg {{ request()->routeIs('tasks.kanban') ? 'active' : '' }}">
                            <i class="fas fa-columns w-4 h-4 mr-3 flex-shrink-0"></i>
                            <span>Kanban Board</span>
                        </a>
                    </div>
                    
                    <!-- Calendar -->
                    <a href="{{ route('calendar.index') }}" class="nav-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar w-5 h-5 mr-3 flex-shrink-0"></i>
                        <span class="font-medium">Calendar</span>
                    </a>
                    
                    <!-- Time Tracker -->
                    <a href="{{ route('time-logs.index') }}" class="nav-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('time-logs.*') ? 'active' : '' }}">
                        <i class="fas fa-clock w-5 h-5 mr-3 flex-shrink-0"></i>
                        <span class="font-medium">Time Tracker</span>
                    </a>

                    <!-- Holidays -->
                    <a href="{{ route('holidays.index') }}" class="nav-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('holidays.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-day w-5 h-5 mr-3 flex-shrink-0"></i>
                        <span class="font-medium">Holidays</span>
                    </a>

                    @can('view user performance')
                    <!-- User Performance -->
                    <a href="{{ route('user-performance.index') }}" class="nav-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('user-performance.*') ? 'active' : '' }}">
                        <i class="fas fa-user-clock w-5 h-5 mr-3 flex-shrink-0"></i>
                        <span class="font-medium">User Performance</span>
                    </a>
                    @endcan
                    
                    <!-- Team -->
                    <a href="{{ route('team.index') }}" class="nav-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('team.*') ? 'active' : '' }}">
                        <i class="fas fa-users w-5 h-5 mr-3 flex-shrink-0"></i>
                        <span class="font-medium">Team</span>
                    </a>
                    
                    <!-- Reports -->
                    <a href="{{ route('reports.index') }}" class="nav-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar w-5 h-5 mr-3 flex-shrink-0"></i>
                        <span class="font-medium">Reports</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Header -->
        <header class="app-header">
    <div class="flex items-center justify-between h-full w-full">

        <!-- LEFT SIDE: App Name + Page Title + Mobile Toggle -->
        <div class="flex items-center space-x-4">

            <!-- Mobile Sidebar Toggle -->
            <button class="lg:hidden text-gray-500 hover:text-gray-700 p-2 rounded-lg hover:bg-gray-100"
                    onclick="toggleSidebar()">
                <i class="fas fa-bars w-5 h-5"></i>
            </button>

            <!-- App Name -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                    <span class="mr-2">WorkSphere</span>
                </h1>

                <p class="text-sm text-gray-500 leading-none">
                    @yield('page-title', 'Dashboard')
                </p>
            </div>

        </div>

        <!-- RIGHT SIDE: Actions -->
        <div class="flex items-center space-x-3">

            <!-- Quick Actions -->
            <div class="hidden md:flex items-center space-x-2">
                @can('create', App\Models\Project::class)
                    <a href="{{ route('projects.create') }}"
                        class="btn-primary text-sm">
                        <i class="fas fa-plus mr-1"></i> New Project
                    </a>
                @endcan

                <a href="{{ route('tasks.create') }}"
                    class="px-3 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <i class="fas fa-plus mr-1"></i> New Task
                </a>
            </div>

            <!-- Notifications -->
            <button class="relative p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-all">
                <i class="fas fa-bell w-5 h-5"></i>
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
            </button>

            <!-- User Menu -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                        class="flex items-center space-x-2 p-2 text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-all">

                    <img src="{{ auth()->user()->avatar_url }}"
                         class="w-8 h-8 rounded-full border-2 border-gray-200">

                    <div class="hidden md:block text-left">
                        <div class="text-sm font-medium">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-gray-500">{{ auth()->user()->roles->first()?->name ?? 'User' }}</div>
                    </div>

                    <i class="fas fa-chevron-down w-3 h-3 hidden sm:block"></i>
                </button>

                <div x-show="open" @click.away="open = false" x-transition
                     class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-2 z-50 border">

                    <div class="px-4 py-2 border-b">
                        <div class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-gray-500">{{ auth()->user()->email }}</div>
                    </div>

                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-all">
                        <i class="fas fa-user w-4 h-4 mr-3"></i> Profile Settings
                    </a>

                    <a href="{{ route('dashboard') }}"
                        class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-all">
                        <i class="fas fa-tachometer-alt w-4 h-4 mr-3"></i> Dashboard
                    </a>

                    <div class="border-t my-1"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-all">
                            <i class="fas fa-sign-out-alt w-4 h-4 mr-3"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>
</header>


        <!-- Main Content -->
        <main class="app-main">
            <!-- Fixed Toast Notifications -->
            @if(session('success'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-init="setTimeout(() => show = false, 3000)"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform -translate-y-full"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100 transform translate-y-0"
                     x-transition:leave-end="opacity-0 transform -translate-y-full"
                     class="absolute top-0 left-1/2 transform -translate-x-1/2 z-50 max-w-md w-full mx-4 bg-green-500 rounded-lg shadow-xl overflow-hidden" 
                     style="margin-top: 0.5rem;"
                     role="alert">
                    <div class="flex items-center p-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-lg"></i>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-sm font-semibold text-white">Success!</p>
                            <p class="text-sm text-white text-opacity-95">{{ session('success') }}</p>
                        </div>
                        <button @click="show = false" class="ml-3 flex-shrink-0 text-white hover:text-opacity-80">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="h-1 bg-green-600">
                        <div class="h-full bg-green-300" style="animation: progress 3s linear forwards;"></div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform -translate-y-full"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100 transform translate-y-0"
                     x-transition:leave-end="opacity-0 transform -translate-y-full"
                     class="absolute top-0 left-1/2 transform -translate-x-1/2 z-50 max-w-md w-full mx-4 bg-red-500 rounded-lg shadow-xl overflow-hidden" 
                     style="margin-top: 0.5rem;"
                     role="alert">
                    <div class="flex items-center p-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-sm font-semibold text-white">Error!</p>
                            <p class="text-sm text-white text-opacity-95">{{ session('error') }}</p>
                        </div>
                        <button @click="show = false" class="ml-3 flex-shrink-0 text-white hover:text-opacity-80">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="h-1 bg-red-600">
                        <div class="h-full bg-red-300" style="animation: progress 5s linear forwards;"></div>
                    </div>
                </div>
            @endif

            <style>
                @keyframes progress {
                    from { width: 100%; }
                    to { width: 0%; }
                }
            </style>

            @yield('content')
        </main>
    </div>

    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <!-- Livewire Scripts -->
    @livewireScripts
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('active');
        }
        
        // Close sidebar when clicking on a link on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('#sidebar a');
            const isMobile = window.innerWidth < 1024;
            
            if (isMobile) {
                sidebarLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        const sidebar = document.getElementById('sidebar');
                        const overlay = document.getElementById('sidebar-overlay');
                        sidebar.classList.remove('mobile-open');
                        overlay.classList.remove('active');
                    });
                });
            }
        });

        // Livewire event listeners
        document.addEventListener('livewire:init', () => {
            Livewire.on('success', (message) => {
                // Show success toast
                showToast(message, 'success');
            });

            Livewire.on('error', (message) => {
                // Show error toast
                showToast(message, 'error');
            });
        });

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast fixed top-4 right-4 z-50 px-6 py-4 rounded-lg text-white shadow-xl ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            } transform transition-all duration-300 translate-x-full max-w-sm`;
            
            toast.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-3"></i>
                    <span class="font-medium">${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-x-full');
            }, 100);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (document.body.contains(toast)) {
                    toast.classList.add('translate-x-full');
                    setTimeout(() => {
                        if (document.body.contains(toast)) {
                            document.body.removeChild(toast);
                        }
                    }, 300);
                }
            }, 5000);
        }
    </script>
    
    @stack('scripts')
</body>
</html>