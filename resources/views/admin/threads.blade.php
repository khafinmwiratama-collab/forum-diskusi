@extends('layouts.app')

@section('title', 'Manage Threads')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Manage Threads</h1>
    <p class="text-gray-600">Total: {{ $threads->total() }} thread</p>
</div>

<!-- Navigation Tabs -->
<div class="bg-white border-b mb-6">
    <div class="flex space-x-0">
        <a href="{{ route('admin.index') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Dashboard</a>
        <a href="{{ route('admin.threads') }}" class="px-6 py-3 border-b-2 border-blue-600 text-blue-600 font-semibold">Manage Threads</a>
        <a href="{{ route('admin.comments') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Manage Comments</a>
        <a href="{{ route('admin.users') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Manage Users</a>
    </div>
</div>

<!-- Threads Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Judul</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Penulis</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Komentar</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Dibuat</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($threads as $thread)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <a href="{{ route('threads.show', $thread) }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                            {{ substr($thread->title, 0, 50) }}...
                        </a>
                    </td>
                    <td class="px-6 py-4">{{ $thread->author->name }}</td>
                    <td class="px-6 py-4">{{ $thread->comments->count() }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $thread->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('threads.show', $thread) }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold mr-3">Lihat</a>
                        <form method="POST" action="{{ route('admin.deleteThread', $thread) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-600">Belum ada thread</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="flex justify-center mt-6">
    {{ $threads->links() }}
</div>
@endsection
