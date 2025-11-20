@extends('layouts.app')

@section('title', 'Daftar Thread')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 rounded-2xl p-12 mb-8 text-white shadow-xl">
    <h1 class="text-4xl font-bold mb-3">Daftar Thread Diskusi</h1>
    <p class="text-lg text-blue-100">Diskusikan tentang pemrograman dan berbagi pengetahuan dengan komunitas developer Indonesia</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <div class="sticky top-20">
            <!-- User Card -->
            @auth
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl shadow-lg p-6 mb-6 border border-blue-100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-sm text-gray-600">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    
                    @if(Auth::user()->isAdmin())
                        <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold mb-4">ADMIN</span>
                    @else
                        <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold mb-4">USER</span>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <a href="{{ route('threads.create') }}" class="block w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 rounded-xl text-center hover:from-blue-700 hover:to-indigo-700 transition shadow-lg">
                        + Buat Thread Baru
                    </a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="block w-full bg-purple-600 text-white font-bold py-3 rounded-xl text-center hover:bg-purple-700 transition shadow-lg">
                            📊 Admin Panel
                        </a>
                    @endif
                </div>
            @else
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl shadow-lg p-6 border border-blue-100 text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center text-white text-2xl mx-auto mb-4">
                        🔒
                    </div>
                    <p class="text-gray-700 font-semibold mb-4">Silakan login untuk membuat thread</p>
                    <div class="space-y-3">
                        <a href="{{ route('login') }}" class="block w-full bg-blue-600 text-white font-bold py-2.5 rounded-lg hover:bg-blue-700 transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="block w-full bg-white text-blue-600 font-bold py-2.5 rounded-lg border-2 border-blue-600 hover:bg-blue-50 transition">
                            Daftar
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-3 space-y-4">
        @forelse($threads as $thread)
            <div class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <a href="{{ route('threads.show', $thread) }}" class="text-2xl font-bold text-gray-900 hover:text-blue-600 transition group-hover:text-blue-600">
                            {{ $thread->title }}
                        </a>
                        <div class="flex items-center gap-4 mt-2 text-sm text-gray-600">
                            <span class="flex items-center">
                                <span class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white text-xs font-bold mr-2">
                                    {{ strtoupper(substr($thread->author->name, 0, 1)) }}
                                </span>
                                <strong class="text-gray-900">{{ $thread->author->name }}</strong>
                            </span>
                            <span>{{ $thread->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-block bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-sm font-bold">
                            💬 {{ $thread->comments->count() }} Komentar
                        </span>
                    </div>
                </div>

                <p class="text-gray-700 mb-4 line-clamp-2 leading-relaxed">
                    {{ substr($thread->content, 0, 200) }}...
                </p>

                <a href="{{ route('threads.show', $thread) }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-bold group-hover:translate-x-1 transition">
                    Baca Selengkapnya 
                    <span class="ml-2">→</span>
                </a>
            </div>
        @empty
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl shadow-md p-12 text-center border border-blue-100">
                <div class="text-6xl mb-4">📝</div>
                <p class="text-xl text-gray-700 font-semibold mb-2">Belum ada thread</p>
                <p class="text-gray-600 mb-6">Jadilah yang pertama membuat thread diskusi!</p>
                @auth
                    <a href="{{ route('threads.create') }}" class="inline-block bg-blue-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-blue-700 transition">
                        Buat Thread Sekarang
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block bg-blue-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-blue-700 transition">
                        Login untuk Membuat Thread
                    </a>
                @endauth
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="flex justify-center pt-4">
            {{ $threads->links() }}
        </div>
    </div>
</div>
@endsection
