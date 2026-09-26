@extends('admin.layouts.admin')

@section('title', 'User Detail - Admin')
@section('page-title', 'Users')

@push('scripts')
<script>
    // Show session messages
    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#3B82F6',
            confirmButtonText: 'OK'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: 'Gagal!',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    @endif

    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus User?',
            text: `Yakin hapus user "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-form');
                form.action = `/admin/users/${id}`;
                form.submit();
            }
        });
    }

    function confirmRestore(id, name) {
        Swal.fire({
            title: 'Restore User?',
            text: `Yakin restore user "${name}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#22c55e',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Restore',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('action-form');
                form.action = `/admin/users/${id}/restore`;
                form.submit();
            }
        });
    }

    function confirmForceDelete(id, name) {
        Swal.fire({
            title: 'Hapus Permanen?',
            text: `Yakin hapus permanen user "${name}"? Data tidak bisa dikembalikan!`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Hapus Permanen',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('action-form');
                form.action = `/admin/users/${id}/force`;
                form.innerHTML = '@csrf @method("DELETE")';
                form.submit();
            }
        });
    }
</script>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-gray-500 hover:text-gray-700">
        <i class="fas fa-arrow-left mr-2"></i> Back to Users
    </a>

    <!-- User Profile Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div class="flex items-center">
                <div class="w-20 h-20 rounded-full bg-primary flex items-center justify-center">
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover">
                    @else
                        <span class="text-white text-2xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="ml-6">
                    <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                    <p class="text-gray-500">{{ $user->email }}</p>
                    <div class="flex items-center mt-2 space-x-4">
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                        @if($user->email_verified_at)
                            <span class="flex items-center text-sm text-green-600">
                                <i class="fas fa-check-circle mr-1"></i> Verified
                            </span>
                        @else
                            <span class="flex items-center text-sm text-yellow-600">
                                <i class="fas fa-exclamation-circle mr-1"></i> Unverified
                            </span>
                        @endif
                        @if($user->deleted_at)
                            <span class="flex items-center text-sm text-red-600">
                                <i class="fas fa-trash mr-1"></i> Deleted
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- User Info -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Job Description</p>
                <p class="font-medium text-gray-800 mt-1">{{ $user->jobdesc ?? '-' }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-medium text-gray-800 mt-1">{{ $user->phone ?? '-' }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Joined</p>
                <p class="font-medium text-gray-800 mt-1">{{ $user->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Targets</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_targets'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-bullseye text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-2 text-sm text-gray-500">
                <span class="text-green-600">{{ $stats['completed_targets'] }} completed</span>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Tasks</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_tasks'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tasks text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-2 text-sm text-gray-500">
                <span class="text-green-600">{{ $stats['completed_tasks'] }} completed</span>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Notes</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_notes'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-sticky-note text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Completion Rate</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        {{ $stats['total_tasks'] > 0 ? round(($stats['completed_tasks'] / $stats['total_tasks']) * 100) : 0 }}%
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-pie text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- User's Targets -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Recent Targets</h3>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentTargets as $target)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-800">{{ $target->title }}</p>
                        <p class="text-sm text-gray-500">Due: {{ $target->deadline ? $target->deadline->format('d M Y') : '-' }}</p>
                    </div>
                    <span class="px-3 py-1 text-xs font-medium rounded-full
                        @if($target->status == 'completed') bg-green-100 text-green-700
                        @elseif($target->status == 'in_progress') bg-yellow-100 text-yellow-700
                        @else bg-gray-100 text-gray-700
                        @endif">
                        {{ ucfirst(str_replace('_', ' ', $target->status)) }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-bullseye text-3xl mb-2 text-gray-300"></i>
                    <p>Tidak ada target</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Actions</h3>
        <div class="flex flex-wrap gap-3">
            @if($user->deleted_at)
                <button onclick="confirmRestore({{ $user->id }}, '{{ $user->name }}')"
                    class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                    <i class="fas fa-trash-restore mr-2"></i> Restore User
                </button>
                <button onclick="confirmForceDelete({{ $user->id }}, '{{ $user->name }}')"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-user-times mr-2"></i> Delete Permanently
                </button>
            @else
                <button onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')"
                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                    <i class="fas fa-trash mr-2"></i> Delete User
                </button>
            @endif
        </div>
    </div>
</div>

<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
<form id="action-form" method="POST" style="display: none;">
    @csrf
</form>
@endsection
