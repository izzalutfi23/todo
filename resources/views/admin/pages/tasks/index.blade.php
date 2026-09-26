@extends('admin.layouts.admin')

@section('title', 'Tasks - Admin')
@section('page-title', 'Content')

@push('scripts')
<script>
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

    function confirmDelete(id, title) {
        Swal.fire({
            title: 'Hapus Task?',
            text: `Yakin hapus task "${title}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-form');
                form.action = `/admin/tasks/${id}`;
                form.submit();
            }
        });
    }
</script>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Tasks</h2>
            <p class="text-gray-500 text-sm mt-1">Kelola semua task dari user</p>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8">
            <a href="{{ route('admin.tasks', ['archive' => 'active', 'status' => $status ?? 'all', 'search' => $search ?? '']) }}"
                class="py-4 px-1 border-b-2 font-medium text-sm {{ $archive == 'active' || !$archive ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Active
            </a>
            <a href="{{ route('admin.tasks', ['archive' => 'archived', 'status' => $status ?? 'all', 'search' => $search ?? '']) }}"
                class="py-4 px-1 border-b-2 font-medium text-sm {{ $archive == 'archived' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Archived
            </a>
        </nav>
    </div>

    <!-- Search & Status Filter -->
    <div class="flex items-center justify-between">
        <form action="{{ route('admin.tasks') }}" method="GET" class="flex items-center space-x-2">
            <input type="hidden" name="archive" value="{{ $archive ?? 'active' }}">
            <select name="status" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                <option value="all" {{ $status == 'all' || !$status ? 'selected' : '' }}>All Status</option>
                <option value="todo" {{ $status == 'todo' ? 'selected' : '' }}>Todo</option>
                <option value="in_progress" {{ $status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="done" {{ $status == 'done' ? 'selected' : '' }}>Done</option>
                <option value="overdue" {{ $status == 'overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
        </form>
        <form action="{{ route('admin.tasks') }}" method="GET" class="flex items-center space-x-2">
            <input type="hidden" name="archive" value="{{ $archive ?? 'active' }}">
            <input type="hidden" name="status" value="{{ $status ?? 'all' }}">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search tasks..."
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary w-64">
            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-600 transition-colors">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Task</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Target</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tasks as $task)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">{{ $task->title }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                                        <span class="text-white text-xs font-semibold">{{ substr($task->user->name ?? 'U', 0, 1) }}</span>
                                    </div>
                                    <span class="ml-2 text-gray-600">{{ $task->user->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $task->target->title ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                @if($task->due_date)
                                    @if($task->due_date < Carbon\Carbon::today() && $task->status != 'done')
                                        <span class="text-red-600">{{ $task->due_date->format('d M Y') }}</span>
                                    @else
                                        {{ $task->due_date->format('d M Y') }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClass = match($task->status) {
                                        'done' => 'bg-green-100 text-green-700',
                                        'in_progress' => 'bg-blue-100 text-blue-700',
                                        default => 'bg-gray-100 text-gray-700'
                                    };
                                @endphp
                                <span class="px-3 py-1 text-xs font-medium rounded-full {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <button onclick="confirmDelete({{ $task->id }}, '{{ $task->title }}')"
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Delete Task">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-tasks text-4xl mb-3 text-gray-300"></i>
                                <p>Tidak ada task</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Showing {{ $tasks->firstItem() ?? 0 }} to {{ $tasks->lastItem() ?? 0 }} of {{ $tasks->total() }} entries
            </p>
            <div class="flex items-center space-x-2">
                @if($tasks->onFirstPage())
                    <button class="px-3 py-1 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                @else
                    <a href="{{ $tasks->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                @foreach($tasks->getUrlRange(1, $tasks->lastPage()) as $page => $url)
                    @if($page == $tasks->currentPage())
                        <button class="px-3 py-1 bg-primary text-white rounded-lg">{{ $page }}</button>
                    @else
                        <a href="{{ $tasks->appends(request()->query())->url($page) }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">{{ $page }}</a>
                    @endif
                @endforeach

                @if($tasks->hasMorePages())
                    <a href="{{ $tasks->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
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

<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection
