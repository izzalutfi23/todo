@extends('admin.layouts.admin')

@section('title', 'Activity Log - Admin')
@section('page-title', 'Activity Log')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Activity Log</h2>
            <p class="text-gray-500 text-sm mt-1">Log aktivitas platform</p>
        </div>
        <div class="flex items-center space-x-3">
            <form method="GET" action="{{ route('admin.activity-log') }}" class="flex items-center space-x-3">
                <select name="action" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    <option value="all">All Actions</option>
                    <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>Created</option>
                    <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>Updated</option>
                    <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>Deleted</option>
                    <option value="login" {{ request('action') == 'login' ? 'selected' : '' }}>Login</option>
                    <option value="logout" {{ request('action') == 'logout' ? 'selected' : '' }}>Logout</option>
                </select>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-600 transition-colors">
                    <i class="fas fa-filter"></i>
                </button>
                <a href="{{ route('admin.activity-log') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    <i class="fas fa-times"></i>
                </a>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Today</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['today'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">This Week</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['thisWeek'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-week text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">This Month</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['thisMonth'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Logs</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-history text-gray-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Details</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">IP Address</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($activities as $activity)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <span class="flex items-center">
                                    @if(str_contains(strtolower($activity->description), 'logged in'))
                                        <span class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-sign-in-alt text-green-600 text-sm"></i>
                                        </span>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">Login</span>
                                    @elseif(str_contains(strtolower($activity->description), 'logged out'))
                                        <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-sign-out-alt text-red-600 text-sm"></i>
                                        </span>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">Logout</span>
                                    @elseif(str_contains(strtolower($activity->description), 'created'))
                                        <span class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-plus text-blue-600 text-sm"></i>
                                        </span>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">Created</span>
                                    @elseif(str_contains(strtolower($activity->description), 'updated'))
                                        <span class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-edit text-yellow-600 text-sm"></i>
                                        </span>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">Updated</span>
                                    @elseif(str_contains(strtolower($activity->description), 'deleted'))
                                        <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-trash text-red-600 text-sm"></i>
                                        </span>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">Deleted</span>
                                    @else
                                        <span class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-circle text-gray-600 text-xs"></i>
                                        </span>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700">{{ ucfirst($activity->description) }}</span>
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                                        @if($activity->causer && $activity->causer->photo)
                                            <img src="{{ asset('storage/' . $activity->causer->photo) }}" alt="{{ $activity->causer->name }}" class="w-full h-full rounded-full object-cover">
                                        @elseif($activity->causer)
                                            <span class="text-white text-xs font-semibold">{{ substr($activity->causer->name, 0, 1) }}</span>
                                        @else
                                            <span class="text-white text-xs font-semibold">S</span>
                                        @endif
                                    </div>
                                    <span class="ml-2 text-gray-600">{{ $activity->causer ? $activity->causer->name : 'System' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-600 capitalize">{{ str_replace('_', ' ', $activity->log_name) }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-sm max-w-xs truncate" title="{{ $activity->description }}">
                                {{ $activity->description }}
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-sm">
                                {{ $activity->properties['ip'] ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-sm">
                                {{ $activity->created_at->diffForHumans() }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
                                <p>Belum ada aktivitas yang tercatat</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Showing {{ $activities->firstItem() ?? 0 }} to {{ $activities->lastItem() ?? 0 }} of {{ $activities->total() }} entries
            </p>
            <div class="flex items-center space-x-2">
                @if($activities->onFirstPage())
                    <button class="px-3 py-1 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                @else
                    <a href="{{ $activities->previousPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                @foreach($activities->getUrlRange(max(1, $activities->currentPage() - 2), min($activities->lastPage(), $activities->currentPage() + 2)) as $page => $url)
                    @if($page == $activities->currentPage())
                        <button class="px-3 py-1 bg-primary text-white rounded-lg">{{ $page }}</button>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">{{ $page }}</a>
                    @endif
                @endforeach

                @if($activities->hasMorePages())
                    <a href="{{ $activities->nextPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <button class="px-3 py-1 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed" disabled>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
