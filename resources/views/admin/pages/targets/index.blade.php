@extends('admin.layouts.admin')

@section('title', 'Targets - Admin')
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
            title: 'Hapus Target?',
            text: `Yakin hapus target "${title}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-form');
                form.action = `/admin/targets/${id}`;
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
            <h2 class="text-2xl font-bold text-gray-800">Targets</h2>
            <p class="text-gray-500 text-sm mt-1">Kelola semua target dari user</p>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8">
            <a href="{{ route('admin.targets', ['archive' => 'active', 'status' => $status ?? 'all', 'search' => $search ?? '']) }}"
                class="py-4 px-1 border-b-2 font-medium text-sm {{ $archive == 'active' || !$archive ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Active
            </a>
            <a href="{{ route('admin.targets', ['archive' => 'archived', 'status' => $status ?? 'all', 'search' => $search ?? '']) }}"
                class="py-4 px-1 border-b-2 font-medium text-sm {{ $archive == 'archived' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Archived
            </a>
        </nav>
    </div>

    <!-- Search & Status Filter -->
    <div class="flex items-center justify-between">
        <form action="{{ route('admin.targets') }}" method="GET" class="flex items-center space-x-2">
            <input type="hidden" name="archive" value="{{ $archive ?? 'active' }}">
            <select name="status" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                <option value="all" {{ $status == 'all' || !$status ? 'selected' : '' }}>All Status</option>
                <option value="planning" {{ $status == 'planning' ? 'selected' : '' }}>Planning</option>
                <option value="in_progress" {{ $status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </form>
        <form action="{{ route('admin.targets') }}" method="GET" class="flex items-center space-x-2">
            <input type="hidden" name="archive" value="{{ $archive ?? 'active' }}">
            <input type="hidden" name="status" value="{{ $status ?? 'all' }}">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search targets..."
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Target</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deadline</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tasks</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($targets as $target)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">{{ $target->title }}</p>
                                <p class="text-sm text-gray-500 truncate max-w-xs">{{ $target->description ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                                        <span class="text-white text-xs font-semibold">{{ substr($target->user->name ?? 'U', 0, 1) }}</span>
                                    </div>
                                    <span class="ml-2 text-gray-600">{{ $target->user->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $target->deadline ? $target->deadline->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $target->tasks_count ?? 0 }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClass = match($target->status) {
                                        'completed' => 'bg-green-100 text-green-700',
                                        'in_progress' => 'bg-yellow-100 text-yellow-700',
                                        default => 'bg-gray-100 text-gray-700'
                                    };
                                @endphp
                                <span class="px-3 py-1 text-xs font-medium rounded-full {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $target->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <button onclick="confirmDelete({{ $target->id }}, '{{ $target->title }}')"
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Delete Target">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-bullseye text-4xl mb-3 text-gray-300"></i>
                                <p>Tidak ada target</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Showing {{ $targets->firstItem() ?? 0 }} to {{ $targets->lastItem() ?? 0 }} of {{ $targets->total() }} entries
            </p>
            <div class="flex items-center space-x-2">
                @if($targets->onFirstPage())
                    <button class="px-3 py-1 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                @else
                    <a href="{{ $targets->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                @foreach($targets->getUrlRange(1, $targets->lastPage()) as $page => $url)
                    @if($page == $targets->currentPage())
                        <button class="px-3 py-1 bg-primary text-white rounded-lg">{{ $page }}</button>
                    @else
                        <a href="{{ $targets->appends(request()->query())->url($page) }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">{{ $page }}</a>
                    @endif
                @endforeach

                @if($targets->hasMorePages())
                    <a href="{{ $targets->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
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
