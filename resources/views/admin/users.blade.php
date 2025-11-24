@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Manage Users</h1>
    <p class="text-gray-600">Total: {{ $users->total() }} pengguna</p>
</div>

<!-- Navigation Tabs -->
<div class="bg-white border-b mb-6">
    <div class="flex space-x-0">
        <a href="{{ route('admin.index') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Dashboard</a>
        <a href="{{ route('admin.threads') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Manage Threads</a>
        <a href="{{ route('admin.comments') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Manage Comments</a>
        <a href="{{ route('admin.users') }}" class="px-6 py-3 border-b-2 border-blue-600 text-blue-600 font-semibold">Manage Users</a>
    </div>
</div>

<!-- Users Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Nama</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Email</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Role</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Thread</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Komentar</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Bergabung</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr class="border-b hover:bg-gray-50 {{ $user->isBlocked() ? 'bg-gray-100' : '' }}">
                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $user->name }}</td>
                    <td class="px-6 py-4">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $user->isAdmin() ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->isBlocked())
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                <i class="fas fa-ban mr-1"></i>Diblokir
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                <i class="fas fa-check mr-1"></i>Aktif
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $user->threads->count() }}</td>
                    <td class="px-6 py-4">{{ $user->comments->count() }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        @if($user->id !== Auth::id())
                            <div class="flex gap-2 flex-wrap">
                                <!-- Change Role -->
                                <form method="POST" action="{{ route('admin.changeRole', $user) }}" class="inline">
                                    @csrf
                                    <select name="role" class="text-xs px-2 py-1 border border-gray-300 rounded">
                                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    <button type="submit" class="text-blue-600 hover:text-blue-700 text-xs font-semibold">Ubah</button>
                                </form>

                                <!-- Block/Unblock User -->
                                <form method="POST" action="{{ route('admin.blockUser', $user) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-700 text-xs font-semibold">
                                        @if($user->isBlocked())
                                            <i class="fas fa-check-circle mr-1"></i>Unblock
                                        @else
                                            <i class="fas fa-ban mr-1"></i>Block
                                        @endif
                                    </button>
                                </form>

                                <!-- Delete User -->
                                <form method="POST" action="{{ route('admin.deleteUser', $user) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini? Semua thread dan komentar akan dihapus!');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-xs font-semibold">
                                        <i class="fas fa-trash-alt mr-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-gray-600 text-xs">Anda sendiri</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-gray-600">Belum ada pengguna</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="flex justify-center mt-6">
    {{ $users->links() }}
</div>
@endsection
