@extends('admin.layouts.admin')

@section('title', 'Notes - Admin')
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
            title: 'Hapus Note?',
            text: `Yakin hapus note "${title}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-form');
                form.action = `/admin/notes/${id}`;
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
            <h2 class="text-2xl font-bold text-gray-800">Notes</h2>
            <p class="text-gray-500 text-sm mt-1">Kelola semua catatan dari user</p>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8">
            <a href="{{ route('admin.notes', ['archive' => 'active', 'search' => $search ?? '']) }}"
                class="py-4 px-1 border-b-2 font-medium text-sm {{ $archive == 'active' || !$archive ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Active
            </a>
            <a href="{{ route('admin.notes', ['archive' => 'archived', 'search' => $search ?? '']) }}"
                class="py-4 px-1 border-b-2 font-medium text-sm {{ $archive == 'archived' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Archived
            </a>
        </nav>
    </div>

    <!-- Search -->
    <div class="flex justify-end">
        <form action="{{ route('admin.notes') }}" method="GET" class="flex items-center space-x-2">
            <input type="hidden" name="archive" value="{{ $archive ?? 'active' }}">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search notes..."
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary w-64">
            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-600 transition-colors">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- Notes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($notes as $note)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        @if($note->is_pinned)
                            <i class="fas fa-thumbtack text-yellow-500"></i>
                        @endif
                        @if($note->is_archived)
                            <span class="px-2 py-1 text-xs font-medium rounded bg-gray-100 text-gray-500">
                                <i class="fas fa-archive mr-1"></i>Archived
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-2">
                        <button onclick="confirmDelete({{ $note->id }}, '{{ $note->title }}')"
                            class="p-1 text-red-400 hover:text-red-600 transition-colors"
                            title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <h3 class="font-semibold text-gray-800 mb-2">{{ $note->title }}</h3>
                <p class="text-sm text-gray-500 mb-4 line-clamp-3">{{ Str::limit(strip_tags($note->body), 100) }}</p>
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <div class="flex items-center">
                        <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center mr-2">
                            <span class="text-white text-xs">{{ substr($note->user->name ?? 'U', 0, 1) }}</span>
                        </div>
                        <span>{{ $note->user->name ?? '-' }}</span>
                    </div>
                    <span>{{ $note->created_at->diffForHumans() }}</span>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                <i class="fas fa-sticky-note text-4xl mb-3 text-gray-300"></i>
                <p>Tidak ada note</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notes->hasPages())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-6 py-4">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500">
                    Showing {{ $notes->firstItem() ?? 0 }} to {{ $notes->lastItem() ?? 0 }} of {{ $notes->total() }} entries
                </p>
                <div class="flex items-center space-x-2">
                    @if($notes->onFirstPage())
                        <button class="px-3 py-1 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                    @else
                        <a href="{{ $notes->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    @endif

                    @foreach($notes->getUrlRange(1, $notes->lastPage()) as $page => $url)
                        @if($page == $notes->currentPage())
                            <button class="px-3 py-1 bg-primary text-white rounded-lg">{{ $page }}</button>
                        @else
                            <a href="{{ $notes->appends(request()->query())->url($page) }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($notes->hasMorePages())
                        <a href="{{ $notes->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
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
    @endif
</div>

<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection