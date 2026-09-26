<aside class="w-64 bg-dark text-white flex-shrink-0 hidden md:flex flex-col">
    <!-- Logo -->
    <div class="h-16 flex items-center px-6 border-b border-gray-700">
        <img src="{{ asset('logo/todo-full.png') }}" alt="Todo App" class="h-12 w-20 rounded-lg mr-3">
        <span class="font-bold text-lg">Todo App</span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4">
        <!-- Overview -->
        <div class="px-3 mb-2">
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                <i class="fas fa-chart-pie w-6"></i>
                <span class="ml-3">Overview</span>
            </a>
        </div>

        <!-- Users -->
        <div class="px-3 mb-2">
            <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                Users
            </div>
            <a href="{{ route('admin.users.index') }}"
                class="flex items-center px-4 py-2.5 rounded-lg transition-colors text-gray-300 hover:bg-gray-700 hover:text-white ml-3 {{ request()->routeIs('admin.users.index') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-users w-6"></i>
                <span class="ml-3">Users</span>
            </a>
            <a href="{{ route('admin.users.deleted') }}"
                class="flex items-center px-4 py-2.5 rounded-lg transition-colors text-gray-300 hover:bg-gray-700 hover:text-white ml-3 {{ request()->routeIs('admin.users.deleted') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-user-slash w-6"></i>
                <span class="ml-3">Deleted Users</span>
            </a>
        </div>

        <!-- Content -->
        <div class="px-3 mb-2">
            <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                Content
            </div>
            <a href="{{ route('admin.targets') }}"
                class="flex items-center px-4 py-2.5 rounded-lg transition-colors text-gray-300 hover:bg-gray-700 hover:text-white ml-3 {{ request()->routeIs('admin.targets*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-bullseye w-6"></i>
                <span class="ml-3">Targets</span>
            </a>
            <a href="{{ route('admin.tasks') }}"
                class="flex items-center px-4 py-2.5 rounded-lg transition-colors text-gray-300 hover:bg-gray-700 hover:text-white ml-3 {{ request()->routeIs('admin.tasks*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-tasks w-6"></i>
                <span class="ml-3">Tasks</span>
            </a>
            <a href="{{ route('admin.notes') }}"
                class="flex items-center px-4 py-2.5 rounded-lg transition-colors text-gray-300 hover:bg-gray-700 hover:text-white ml-3 {{ request()->routeIs('admin.notes*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-sticky-note w-6"></i>
                <span class="ml-3">Notes</span>
            </a>
        </div>

        <!-- Statistics -->
        <div class="px-3 mb-2">
            <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                Statistics
            </div>
            <a href="{{ route('admin.statistics') }}"
                class="flex items-center px-4 py-2.5 rounded-lg transition-colors text-gray-300 hover:bg-gray-700 hover:text-white ml-3 {{ request()->routeIs('admin.statistics*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-chart-bar w-6"></i>
                <span class="ml-3">Statistics</span>
            </a>
        </div>

        <!-- System -->
        <div class="px-3 mb-2">
            <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                System
            </div>
            <a href="{{ route('admin.activity-log') }}"
                class="flex items-center px-4 py-2.5 rounded-lg transition-colors text-gray-300 hover:bg-gray-700 hover:text-white ml-3 {{ request()->routeIs('admin.activity-log*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-history w-6"></i>
                <span class="ml-3">Activity Log</span>
            </a>
            <a href="{{ route('admin.settings') }}"
                class="flex items-center px-4 py-2.5 rounded-lg transition-colors text-gray-300 hover:bg-gray-700 hover:text-white ml-3 {{ request()->routeIs('admin.settings*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-cog w-6"></i>
                <span class="ml-3">Settings</span>
            </a>
        </div>
    </nav>

    <!-- User Profile -->
    <div class="p-4 border-t border-gray-700">
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center">
                <span class="text-white font-semibold">{{ substr(auth()->user()->name, 0, 1) }}</span>
            </div>
            <div class="ml-3 flex-1 min-w-0">
                <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>
</aside>
