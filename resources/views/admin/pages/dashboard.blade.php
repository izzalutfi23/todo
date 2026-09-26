@extends('admin.layouts.admin')

@section('title', 'Dashboard - Admin')
@section('page-title', 'Overview')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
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
            <div class="mt-4 flex items-center text-sm">
                <span class="{{ $usersGrowth >= 0 ? 'text-green-500' : 'text-red-500' }}">
                    <i class="fas fa-arrow-{{ $usersGrowth >= 0 ? 'up' : 'down' }} mr-1"></i>{{ abs($usersGrowth) }}%
                </span>
                <span class="text-gray-500 ml-2">dari bulan lalu</span>
            </div>
        </div>

        <!-- Active Users -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Active Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $activeUsers }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-check text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500"><i class="fas fa-check mr-1"></i>{{ round(($activeUsers / $totalUsers) * 100, 1) }}%</span>
                <span class="text-gray-500 ml-2">dari total user</span>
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
            <div class="mt-4 flex items-center text-sm">
                <span class="{{ $completionRate >= 50 ? 'text-green-500' : 'text-yellow-500' }}">{{ $completionRate }}%</span>
                <span class="text-gray-500 ml-2">completion rate</span>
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
            <div class="mt-4 flex items-center text-sm">
                <span class="{{ $overdueTasks > 0 ? 'text-red-500' : 'text-green-500' }}">
                    <i class="fas fa-{{ $overdueTasks > 0 ? 'exclamation' : 'check' }} mr-1"></i>{{ $overdueTasks > 0 ? 'Butuh perhatian' : 'Tidak ada' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Secondary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Targets -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Targets</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalTargets }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-bullseye text-blue-600"></i>
                </div>
            </div>
            <div class="mt-3 text-sm text-gray-500">
                <span class="text-yellow-500">{{ $activeTargets }} active</span> •
                <span class="text-green-500">{{ $completedTargets }} completed</span>
            </div>
        </div>

        <!-- Notes -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Notes</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalNotes }}</p>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-sticky-note text-yellow-600"></i>
                </div>
            </div>
            <div class="mt-3 text-sm text-gray-500">
                <span class="text-yellow-500">{{ $pinnedNotes }} pinned</span>
            </div>
        </div>

        <!-- Tasks This Month -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">New Tasks (Bulan Ini)</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $tasksCreatedThisMonth ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-plus-circle text-purple-600"></i>
                </div>
            </div>
            <div class="mt-3 text-sm">
                <span class="{{ $tasksGrowth >= 0 ? 'text-green-500' : 'text-red-500' }}">
                    <i class="fas fa-arrow-{{ $tasksGrowth >= 0 ? 'up' : 'down' }} mr-1"></i>{{ abs($tasksGrowth) }}%
                </span>
                <span class="text-gray-500 ml-1">vs bulan lalu</span>
            </div>
        </div>
    </div>

    <!-- Charts & Top Users -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Weekly Tasks Chart -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tasks Mingguan</h3>
            <div class="h-96">
                <canvas id="weeklyTasksChart"></canvas>
            </div>
        </div>

        <!-- Top Users -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Performers</h3>
            <div class="space-y-4">
                @forelse($topUsers as $index => $user)
                    <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full {{ $index == 0 ? 'bg-yellow-400' : ($index == 1 ? 'bg-gray-300' : ($index == 2 ? 'bg-orange-400' : 'bg-gray-200')) }} flex items-center justify-center mr-3">
                                @if($index < 3)
                                    <i class="fas fa-trophy text-white text-xs"></i>
                                @else
                                    <span class="text-gray-600 text-sm font-semibold">{{ $index + 1 }}</span>
                                @endif
                            </div>
                            <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center">
                                @if($user->photo)
                                    <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover">
                                @else
                                    <span class="text-white font-semibold">{{ substr($user->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="ml-3">
                                <p class="font-medium text-gray-800">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->completed_targets_count ?? 0 }} targets completed</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-gray-800">{{ $user->completed_targets_count ?? 0 }}</p>
                            <p class="text-xs text-gray-500">completed</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada data user</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Aktivitas Terbaru</h3>
            <a href="{{ route('admin.activity-log') }}" class="text-sm text-primary hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentTasks as $task)
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center mr-3">
                            <span class="text-white font-semibold text-sm">{{ substr($task->user->name ?? 'U', 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">
                                <span class="text-gray-500">@</span>{{ $task->user->name ?? 'Unknown' }}
                                @if($task->wasRecentlyCreated)
                                    membuat task baru
                                @else
                                    mengupdate task
                                @endif
                            </p>
                            <p class="text-sm text-gray-500">{{ $task->title }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 text-xs font-medium rounded-full
                        @if($task->status == 'done') bg-green-100 text-green-700
                        @elseif($task->status == 'in_progress') bg-blue-100 text-blue-700
                        @else bg-gray-100 text-gray-700
                        @endif">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                    <p>Belum ada aktivitas terbaru</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Weekly Tasks Chart
    const ctx = document.getElementById('weeklyTasksChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']) !!},
            datasets: [
                {
                    label: 'Created',
                    data: {!! json_encode($dailyTasksCreated ?? array_fill(0, 7, 0)) !!},
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderRadius: 4,
                },
                {
                    label: 'Completed',
                    data: {!! json_encode($dailyTasksCompleted ?? array_fill(0, 7, 0)) !!},
                    backgroundColor: 'rgba(34, 197, 94, 0.8)',
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Tasks'
                    }
                }
            }
        }
    });
</script>
@endpush
