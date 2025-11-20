@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<!-- Header dengan Gradient -->
<div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-xl shadow-lg p-8 text-white mb-8">
    <h1 class="text-4xl font-bold mb-2">Admin Dashboard</h1>
    <p class="text-indigo-100">Kelola forum, pengguna, dan konten dari sini</p>
</div>

<!-- Navigation Tabs -->
<div class="bg-white rounded-lg shadow-md mb-8 overflow-hidden">
    <div class="flex border-b">
        <a href="{{ route('admin.index') }}" class="px-6 py-4 border-b-2 border-blue-600 text-blue-600 font-semibold hover:bg-blue-50 transition">Dashboard</a>
        <a href="{{ route('admin.threads') }}" class="px-6 py-4 border-b-2 border-transparent text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-semibold transition">Manage Threads</a>
        <a href="{{ route('admin.comments') }}" class="px-6 py-4 border-b-2 border-transparent text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-semibold transition">Manage Comments</a>
        <a href="{{ route('admin.users') }}" class="px-6 py-4 border-b-2 border-transparent text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-semibold transition">Manage Users</a>
    </div>
</div>

<!-- Statistics Cards dengan Gradient Icons -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold mb-1">Total Pengguna</p>
                <p class="text-3xl font-bold text-gray-900">{{ $total_users }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 12H9m6 0a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold mb-1">Total Thread</p>
                <p class="text-3xl font-bold text-gray-900">{{ $total_threads }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold mb-1">Total Komentar</p>
                <p class="text-3xl font-bold text-gray-900">{{ $total_comments }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2h-3.28l-4 4v-4z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold mb-1">Rata-rata Komentar</p>
                <p class="text-3xl font-bold text-gray-900">{{ $total_threads > 0 ? round($total_comments / $total_threads, 2) : 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Recent Threads & Comments -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 1 1 0 010 2H4zm12 0a1 1 0 110 2h2a2 2 0 01-2-2z"></path>
                    <path fill-rule="evenodd" d="M6 10a1 1 0 011 1v4a1 1 0 11-2 0v-4a1 1 0 011-1zm4-3a1 1 0 000 2h4a1 1 0 100-2h-4zm5 5a1 1 0 110 2H7a1 1 0 110-2h8z"></path>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Thread Terbaru</h2>
        </div>
        <div class="space-y-3">
            @forelse($recent_threads as $thread)
                <div class="pb-3 border-b last:border-b-0">
                    <p class="font-semibold text-gray-900 text-sm">{{ $thread->title }}</p>
                    <p class="text-xs text-gray-500">{{ $thread->author->name }} • {{ $thread->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-gray-600 text-center py-4">Belum ada thread</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Comments -->
    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0L10 9.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"></path>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Komentar Terbaru</h2>
        </div>
        <div class="space-y-3">
            @forelse($recent_comments as $comment)
                <div class="pb-3 border-b last:border-b-0">
                    <p class="font-semibold text-gray-900 text-sm">{{ $comment->author->name }}</p>
                    <p class="text-xs text-gray-600">{{ substr($comment->content, 0, 50) }}...</p>
                    <p class="text-xs text-gray-500">{{ $comment->thread->title }} • {{ $comment->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-gray-600 text-center py-4">Belum ada komentar</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
    <div class="flex items-center mb-4">
        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
            <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 107.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z"></path>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-900">Aksi Cepat</h2>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.threads') }}" class="px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition font-semibold shadow-md hover:shadow-lg">
            Manage Threads
        </a>
        <a href="{{ route('admin.comments') }}" class="px-5 py-2.5 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition font-semibold shadow-md hover:shadow-lg">
            Manage Comments
        </a>
        <a href="{{ route('admin.users') }}" class="px-5 py-2.5 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg hover:from-purple-600 hover:to-purple-700 transition font-semibold shadow-md hover:shadow-lg">
            Manage Users
        </a>
    </div>
</div>
@endsection
