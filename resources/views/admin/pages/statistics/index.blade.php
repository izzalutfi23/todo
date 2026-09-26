@extends('admin.layouts.admin')

@section('title', 'Statistics - Admin')
@section('page-title', 'Statistics')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Statistics</h2>
            <p class="text-gray-500 text-sm mt-1">Analytics dan performa platform</p>
        </div>
    </div>

    <!-- Overview Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalUsers }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm">
                <span class="{{ $usersGrowth >= 0 ? 'text-green-500' : 'text-red-500' }}">
                    <i class="fas fa-arrow-{{ $usersGrowth >= 0 ? 'up' : 'down' }} mr-1"></i>{{ abs($usersGrowth) }}%
                </span>
                <span class="text-gray-500 ml-2">new this month</span>
            </div>
        </div>

        <!-- Total Tasks -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Tasks</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalTasks }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tasks text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm">
                <span class="{{ $tasksGrowth >= 0 ? 'text-green-500' : 'text-red-500' }}">
                    <i class="fas fa-arrow-{{ $tasksGrowth >= 0 ? 'up' : 'down' }} mr-1"></i>{{ abs($tasksGrowth) }}%
                </span>
                <span class="text-gray-500 ml-2">created this month</span>
            </div>
        </div>

        <!-- Completion Rate -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Completion Rate</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $completionRate }}%</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 text-sm text-gray-500">
                {{ $completedTasks }}/{{ $totalTasks }} tasks completed
            </div>
        </div>

        <!-- Overdue Tasks -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Overdue Tasks</p>
                    <p class="text-3xl font-bold {{ $overdueTasks > 0 ? 'text-red-600' : 'text-gray-800' }} mt-1">{{ $overdueTasks }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-3 text-sm {{ $overdueTasks > 0 ? 'text-red-500' : 'text-green-500' }}">
                <i class="fas {{ $overdueTasks > 0 ? 'fa-exclamation' : 'fa-check' }} mr-1"></i>
                {{ $overdueTasks > 0 ? 'Needs attention' : 'All on track' }}
            </div>
        </div>
    </div>

    <!-- Content Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Targets -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium text-gray-500">Targets</p>
                <i class="fas fa-bullseye text-gray-400"></i>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Active</span>
                    <span class="font-semibold text-gray-800">{{ $activeTargets }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Completed</span>
                    <span class="font-semibold text-green-600">{{ $completedTargets }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Total</span>
                    <span class="font-semibold text-gray-800">{{ $totalTargets }}</span>
                </div>
            </div>
        </div>

        <!-- Tasks -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium text-gray-500">Tasks</p>
                <i class="fas fa-tasks text-gray-400"></i>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Done</span>
                    <span class="font-semibold text-green-600">{{ $completedTasks }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Pending</span>
                    <span class="font-semibold text-yellow-600">{{ $totalTasks - $completedTasks }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Total</span>
                    <span class="font-semibold text-gray-800">{{ $totalTasks }}</span>
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium text-gray-500">Notes</p>
                <i class="fas fa-sticky-note text-gray-400"></i>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Active</span>
                    <span class="font-semibold text-gray-800">{{ $totalNotes - $archivedNotes }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Pinned</span>
                    <span class="font-semibold text-yellow-600">{{ $pinnedNotes }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Archived</span>
                    <span class="font-semibold text-gray-600">{{ $archivedNotes }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Daily Chart -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tasks Harian (7 Hari)</h3>
            <div class="h-64">
                <canvas id="dailyChart"></canvas>
            </div>
        </div>

        <!-- Weekly Chart -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tasks Mingguan (4 Minggu)</h3>
            <div class="h-64">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Performers -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">Top Performers</h3>
            <p class="text-sm text-gray-500">User dengan target completed terbanyak</p>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($topUsers as $index => $user)
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ $index == 0 ? 'bg-yellow-400' : ($index == 1 ? 'bg-gray-300' : ($index == 2 ? 'bg-orange-400' : 'bg-gray-200')) }} flex items-center justify-center mr-3">
                            @if($index < 3)
                                <i class="fas fa-trophy text-white text-xs"></i>
                            @else
                                <span class="text-gray-600 text-sm font-semibold">{{ $index + 1 }}</span>
                            @endif
                        </div>
                        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center mr-3">
                            @if($user->photo)
                                <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover">
                            @else
                                <span class="text-white font-semibold">{{ substr($user->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">{{ $user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $user->completed_targets_count }} targets completed</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-gray-800">{{ $user->completed_targets_count }}</p>
                        <p class="text-xs text-gray-500">completed</p>
                    </div>
                </div>
            @empty
                <div class="px-6 py-12 text-center text-gray-500">
                    <i class="fas fa-users text-4xl mb-3 text-gray-300"></i>
                    <p>Belum ada data</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@prepend('scripts')
<script>
    // Daily Chart
    const dailyCtx = document.getElementById('dailyChart').getContext('2d');
    new Chart(dailyCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($days) !!},
            datasets: [
                {
                    label: 'Created',
                    data: {!! json_encode($dailyCreated) !!},
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderRadius: 4,
                },
                {
                    label: 'Completed',
                    data: {!! json_encode($dailyCompleted) !!},
                    backgroundColor: 'rgba(34, 197, 94, 0.7)',
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, padding: 20 } }
            },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Weekly Chart
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(weeklyCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($weeklyData, 'label')) !!},
            datasets: [
                {
                    label: 'Created',
                    data: {!! json_encode(array_column($weeklyData, 'created')) !!},
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4,
                },
                {
                    label: 'Completed',
                    data: {!! json_encode(array_column($weeklyData, 'completed')) !!},
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    fill: true,
                    tension: 0.4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, padding: 20 } }
            },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endprepend
@endsection
