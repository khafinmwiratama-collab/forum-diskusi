@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Admin Dashboard</h1>
    <p class="text-gray-600">Kelola forum dan konten dari sini</p>
</div>

<!-- Navigation Tabs -->
<div class="bg-white border-b mb-6">
    <div class="flex space-x-0">
        <a href="{{ route('admin.index') }}" class="px-6 py-3 border-b-2 border-blue-600 text-blue-600 font-semibold">Dashboard</a>
        <a href="{{ route('admin.threads') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Manage Threads</a>
        <a href="{{ route('admin.comments') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Manage Comments</a>
        <a href="{{ route('admin.users') }}" class="px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-gray-900 font-semibold">Manage Users</a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <p class="text-gray-500 text-sm font-semibold">Total Pengguna</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $total_users }}</p>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <p class="text-gray-500 text-sm font-semibold">Total Thread</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $total_threads }}</p>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <p class="text-gray-500 text-sm font-semibold">Total Komentar</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $total_comments }}</p>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <p class="text-gray-500 text-sm font-semibold">Rata-rata Komentar/Thread</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $total_threads > 0 ? round($total_comments / $total_threads, 2) : 0 }}</p>
    </div>
</div>

<!-- Recent Threads -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Thread Terbaru</h2>
        <div class="space-y-3">
            @forelse($recent_threads as $thread)
                <div class="pb-3 border-b last:border-b-0">
                    <p class="font-semibold text-gray-900">{{ $thread->title }}</p>
                    <p class="text-sm text-gray-600">Oleh {{ $thread->author->name }} • {{ $thread->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-gray-600">Belum ada thread</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Comments -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Komentar Terbaru</h2>
        <div class="space-y-3">
            @forelse($recent_comments as $comment)
                <div class="pb-3 border-b last:border-b-0">
                    <p class="font-semibold text-gray-900 text-sm">{{ $comment->author->name }} on {{ $comment->thread->title }}</p>
                    <p class="text-sm text-gray-600">{{ substr($comment->content, 0, 60) }}...</p>
                    <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-gray-600">Belum ada komentar</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">Aksi Cepat</h2>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.threads') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
            Manage Threads
        </a>
        <a href="{{ route('admin.comments') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">
            Manage Comments
        </a>
        <a href="{{ route('admin.users') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-semibold">
            Manage Users
        </a>
    </div>
</div>
@endsection
