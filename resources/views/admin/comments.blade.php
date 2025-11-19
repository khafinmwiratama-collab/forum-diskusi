@extends('layouts.app')

@section('title', 'Manage Comments')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Manage Comments</h1>
    <p class="text-gray-600">Total: {{ $comments->total() }} komentar</p>
</div>

<!-- Navigation Tabs -->
<div class="bg-white border-b mb-6">
    <div class="flex space-x-0">
        <a href="{{ route('admin.index') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Dashboard</a>
        <a href="{{ route('admin.threads') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Manage Threads</a>
        <a href="{{ route('admin.comments') }}" class="px-6 py-3 border-b-2 border-blue-600 text-blue-600 font-semibold">Manage Comments</a>
        <a href="{{ route('admin.users') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Manage Users</a>
    </div>
</div>

<!-- Comments Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Komentar</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Penulis</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Thread</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Dibuat</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comments as $comment)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ substr($comment->content, 0, 50) }}...</td>
                    <td class="px-6 py-4">{{ $comment->author->name }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('threads.show', $comment->thread) }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                            {{ substr($comment->thread->title, 0, 30) }}...
                        </a>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $comment->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('threads.show', $comment->thread) }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold mr-3">Lihat</a>
                        <form method="POST" action="{{ route('admin.deleteComment', $comment) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-600">Belum ada komentar</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="flex justify-center mt-6">
    {{ $comments->links() }}
</div>
@endsection
