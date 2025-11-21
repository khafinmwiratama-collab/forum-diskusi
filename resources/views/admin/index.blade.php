@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<!-- Header dengan Gradient Premium -->
<div class="relative overflow-hidden rounded-3xl mb-12">
    <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 opacity-95"></div>
    <div class="absolute inset-0 backdrop-blur-sm"></div>
    <div class="relative px-8 py-16 text-white">
        <div class="max-w-3xl">
            <h1 class="text-5xl font-bold mb-4 flex items-center gap-3">
                <i class="fas fa-tachometer-alt text-3xl"></i>
                Admin Dashboard
            </h1>
            <p class="text-xl text-white/80">Kelola forum, pengguna, dan konten dengan kontrol penuh</p>
        </div>
    </div>
</div>

<!-- Navigation Tabs Premium -->
<div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-lg mb-12 overflow-hidden border border-white/50">
    <div class="flex border-b border-gray-200 flex-wrap">
        <a href="{{ route('admin.index') }}" class="px-6 py-4 border-b-2 border-purple-600 text-purple-600 font-bold hover:bg-purple-50 transition flex items-center gap-2 bg-purple-50/50">
            <i class="fas fa-chart-line"></i>Dashboard
        </a>
        <a href="{{ route('admin.threads') }}" class="px-6 py-4 border-b-2 border-transparent text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-semibold transition flex items-center gap-2">
            <i class="fas fa-comments"></i>Threads
        </a>
        <a href="{{ route('admin.comments') }}" class="px-6 py-4 border-b-2 border-transparent text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-semibold transition flex items-center gap-2">
            <i class="fas fa-reply"></i>Comments
        </a>
        <a href="{{ route('admin.users') }}" class="px-6 py-4 border-b-2 border-transparent text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-semibold transition flex items-center gap-2">
            <i class="fas fa-users"></i>Users
        </a>
    </div>
</div>

<!-- Statistics Cards dengan Gradient Premium -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <!-- Total Users Card -->
    <div class="group bg-white/80 backdrop-blur-md rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-white/50 hover:border-blue-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-semibold mb-2 flex items-center gap-2">
                    <i class="fas fa-users text-blue-500"></i>Total Pengguna
                </p>
                <p class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-blue-500 bg-clip-text text-transparent">{{ $total_users }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg group-hover:scale-110 transition">
                <i class="fas fa-user-graduate"></i>
            </div>
        </div>
    </div>

    <!-- Total Threads Card -->
    <div class="group bg-white/80 backdrop-blur-md rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-white/50 hover:border-green-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-semibold mb-2 flex items-center gap-2">
                    <i class="fas fa-comments text-green-500"></i>Total Thread
                </p>
                <p class="text-4xl font-bold bg-gradient-to-r from-green-600 to-green-500 bg-clip-text text-transparent">{{ $total_threads }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg group-hover:scale-110 transition">
                <i class="fas fa-comments"></i>
            </div>
        </div>
    </div>

    <!-- Total Comments Card -->
    <div class="group bg-white/80 backdrop-blur-md rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-white/50 hover:border-purple-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-semibold mb-2 flex items-center gap-2">
                    <i class="fas fa-comment-dots text-purple-500"></i>Total Komentar
                </p>
                <p class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-purple-500 bg-clip-text text-transparent">{{ $total_comments }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg group-hover:scale-110 transition">
                <i class="fas fa-comment-dots"></i>
            </div>
        </div>
    </div>

    <!-- Average Comments Card -->
    <div class="group bg-white/80 backdrop-blur-md rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-white/50 hover:border-orange-300 transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-semibold mb-2 flex items-center gap-2">
                    <i class="fas fa-chart-bar text-orange-500"></i>Rata-rata Komentar
                </p>
                <p class="text-4xl font-bold bg-gradient-to-r from-orange-600 to-orange-500 bg-clip-text text-transparent">{{ $total_threads > 0 ? round($total_comments / $total_threads, 2) : 0 }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg group-hover:scale-110 transition">
                <i class="fas fa-chart-bar"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Threads & Comments -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-12">
    <!-- Recent Threads -->
    <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-md hover:shadow-xl transition p-6 border border-white/50">
        <div class="flex items-center mb-6 pb-4 border-b border-gray-200">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-4 text-white shadow-md">
                <i class="fas fa-newspaper text-lg"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Thread Terbaru</h2>
        </div>
        <div class="space-y-3">
            @forelse($recent_threads as $thread)
                <div class="pb-3 border-b last:border-b-0 last:pb-0 hover:bg-gray-50 p-3 rounded-lg transition">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex-1">
                            <p class="font-bold text-gray-900 text-sm">{{ $thread->title }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-user-circle mr-1"></i>{{ $thread->author->name }} 
                                <span class="mx-1">•</span>
                                <i class="fas fa-calendar-alt mr-1"></i>{{ $thread->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs font-bold whitespace-nowrap">
                            {{ $thread->comments->count() }} comments
                        </span>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-gray-300 text-3xl mb-2 block"></i>
                    <p class="text-gray-500">Belum ada thread</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Comments -->
    <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-md hover:shadow-xl transition p-6 border border-white/50">
        <div class="flex items-center mb-6 pb-4 border-b border-gray-200">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mr-4 text-white shadow-md">
                <i class="fas fa-comments text-lg"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Komentar Terbaru</h2>
        </div>
        <div class="space-y-3">
            @forelse($recent_comments as $comment)
                <div class="pb-3 border-b last:border-b-0 last:pb-0 hover:bg-gray-50 p-3 rounded-lg transition">
                    <div class="flex items-start gap-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                            {{ strtoupper(substr($comment->author->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-900 text-sm">{{ $comment->author->name }}</p>
                            <p class="text-xs text-gray-600 mt-1 truncate">{{ substr($comment->content, 0, 60) }}{{ strlen($comment->content) > 60 ? '...' : '' }}</p>
                            <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                <i class="fas fa-link"></i> {{ $comment->thread->title }}
                                <span class="mx-1">•</span>
                                {{ $comment->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-gray-300 text-3xl mb-2 block"></i>
                    <p class="text-gray-500">Belum ada komentar</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-md hover:shadow-xl transition p-6 border border-white/50">
    <div class="flex items-center mb-6 pb-4 border-b border-gray-200">
        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center mr-4 text-white shadow-md">
            <i class="fas fa-bolt text-lg"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Aksi Cepat</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('admin.threads') }}" class="group flex items-center gap-3 p-4 bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-xl transition transform hover:scale-105 shadow-lg hover:shadow-xl">
            <i class="fas fa-comments text-xl group-hover:rotate-12 transition"></i>
            <span class="font-bold">Manage Threads</span>
        </a>
        <a href="{{ route('admin.comments') }}" class="group flex items-center gap-3 p-4 bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-xl transition transform hover:scale-105 shadow-lg hover:shadow-xl">
            <i class="fas fa-reply text-xl group-hover:rotate-12 transition"></i>
            <span class="font-bold">Manage Comments</span>
        </a>
        <a href="{{ route('admin.users') }}" class="group flex items-center gap-3 p-4 bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white rounded-xl transition transform hover:scale-105 shadow-lg hover:shadow-xl">
            <i class="fas fa-users text-xl group-hover:rotate-12 transition"></i>
            <span class="font-bold">Manage Users</span>
        </a>
    </div>
</div>
@endsection
