@extends('admin.layouts.admin')

@section('title', 'Users - Admin')
@section('page-title', 'Users')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Users</h2>
            <p class="text-gray-500 text-sm mt-1">Kelola semua user yang terdaftar</p>
        </div>
    </div>

    <!-- Tabs & Search -->
    <div class="flex items-center justify-between">
        <div class="border-b border-gray-200 flex-1 mr-8">
            <nav class="flex space-x-8">
                <a href="{{ route('admin.users.index', ['tab' => 'all']) }}"
                    class="py-4 px-1 border-b-2 font-medium text-sm {{ $tab == 'all' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    All
                </a>
                <a href="{{ route('admin.users.index', ['tab' => 'active']) }}"
                    class="py-4 px-1 border-b-2 font-medium text-sm {{ $tab == 'active' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    Active
                </a>
                <a href="{{ route('admin.users.index', ['tab' => 'new']) }}"
                    class="py-4 px-1 border-b-2 font-medium text-sm {{ $tab == 'new' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    New
                </a>
            </nav>
        </div>
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-center space-x-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search users..."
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Targets</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tasks</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center">
                                        @if($user->photo)
                                            <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover">
                                        @else
                                            <span class="text-white font-semibold">{{ substr($user->name, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-medium text-gray-800">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $user->jobdesc ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->targets_count ?? 0 }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->tasks_count ?? 0 }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                        class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="View User">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')"
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                        title="Delete User">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-users text-4xl mb-3 text-gray-300"></i>
                                <p>Tidak ada user</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} entries
            </p>
            <div class="flex items-center space-x-2">
                @if($users->onFirstPage())
                    <button class="px-3 py-1 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                @else
                    <a href="{{ $users->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    @if($page == $users->currentPage())
                        <button class="px-3 py-1 bg-primary text-white rounded-lg">{{ $page }}</button>
                    @else
                        <a href="{{ $users->appends(request()->query())->url($page) }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">{{ $page }}</a>
                    @endif
                @endforeach

                @if($users->hasMorePages())
                    <a href="{{ $users->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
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
            text: `Yakin hapus user "${name}"? Data akan dipindahkan ke trash.`,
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
</script>
@endpush
