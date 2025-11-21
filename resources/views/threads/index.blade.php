@extends('layouts.app')

@section('title', 'Daftar Thread')

@section('content')
<!-- Hero Section -->
<div class="relative overflow-hidden rounded-3xl mb-12">
    <div class="absolute inset-0 bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 opacity-90"></div>
    <div class="absolute inset-0 backdrop-blur-sm"></div>
    <div class="relative px-8 py-16 text-white">
        <div class="max-w-3xl">
            <h1 class="text-5xl font-bold mb-4 flex items-center gap-3">
                <i class="fas fa-comments text-3xl"></i>
                Daftar Thread Diskusi
            </h1>
            <p class="text-xl text-white/80 mb-3">Diskusikan tentang pemrograman dan berbagi pengetahuan dengan komunitas developer Indonesia terbesar</p>
            <div class="flex gap-4 text-sm text-white/70">
                <span class="flex items-center gap-2"><i class="fas fa-users"></i> 1000+ Anggota Aktif</span>
                <span class="flex items-center gap-2"><i class="fas fa-comments"></i> 5000+ Diskusi</span>
                <span class="flex items-center gap-2"><i class="fas fa-globe"></i> Bebas & Gratis</span>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <div class="sticky top-24">
            <!-- User Card -->
            @auth
                <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-lg p-6 mb-6 border border-white/50">
                    <div class="flex items-center mb-5">
                        <div class="w-14 h-14 bg-gradient-to-br from-purple-500 via-pink-500 to-red-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="ml-4">
                            <p class="font-bold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-sm text-gray-600">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    
                    @if(Auth::user()->isAdmin())
                        <div class="flex gap-2 mb-5">
                            <span class="bg-gradient-to-r from-red-500 to-pink-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                <i class="fas fa-crown mr-1"></i>ADMIN
                            </span>
                        </div>
                    @else
                        <div class="flex gap-2 mb-5">
                            <span class="bg-gradient-to-r from-emerald-500 to-teal-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                <i class="fas fa-user-circle mr-1"></i>USER
                            </span>
                        </div>
                    @endif

                    <div class="border-t pt-4">
                        <p class="text-xs text-gray-600 mb-2">Statistik Anda</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Threads Dibuat:</span>
                                <span class="font-bold text-gray-900">{{ Auth::user()->threads->count() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Komentar:</span>
                                <span class="font-bold text-gray-900">{{ Auth::user()->comments->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3 mb-6">
                    <a href="{{ route('threads.create') }}" class="block w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-3 rounded-xl text-center hover:from-purple-700 hover:to-pink-700 transition shadow-lg transform hover:scale-105 duration-300 flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i> Buat Thread Baru
                    </a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="block w-full bg-gradient-to-r from-orange-600 to-red-600 text-white font-bold py-3 rounded-xl text-center hover:from-orange-700 hover:to-red-700 transition shadow-lg transform hover:scale-105 duration-300 flex items-center justify-center gap-2">
                            <i class="fas fa-chart-bar"></i> Admin Panel
                        </a>
                    @endif
                </div>

                <!-- Quick Links -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-4 border border-blue-100">
                    <p class="text-xs font-bold text-gray-700 mb-3 uppercase tracking-wider">Navigasi Cepat</p>
                    <div class="space-y-2">
                        <a href="#" class="block text-sm text-gray-700 hover:text-purple-600 transition flex items-center gap-2">
                            <i class="fas fa-bookmark"></i> Bookmark
                        </a>
                        <a href="#" class="block text-sm text-gray-700 hover:text-purple-600 transition flex items-center gap-2">
                            <i class="fas fa-fire"></i> Trending
                        </a>
                        <a href="#" class="block text-sm text-gray-700 hover:text-purple-600 transition flex items-center gap-2">
                            <i class="fas fa-star"></i> Favorit
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-lg p-8 border border-white/50 text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center text-white text-3xl mx-auto mb-4 shadow-lg">
                        <i class="fas fa-lock"></i>
                    </div>
                    <p class="text-gray-900 font-bold text-lg mb-2">Bergabunglah Sekarang</p>
                    <p class="text-gray-600 text-sm mb-6">Silakan login untuk membuat dan membalas thread diskusi</p>
                    <div class="space-y-3">
                        <a href="{{ route('login') }}" class="block w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-3 rounded-xl hover:from-purple-700 hover:to-pink-700 transition transform hover:scale-105 duration-300">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="block w-full bg-white text-purple-600 font-bold py-3 rounded-xl border-2 border-purple-600 hover:bg-purple-50 transition">
                            <i class="fas fa-user-plus mr-2"></i> Daftar
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-3">
        @forelse($threads as $thread)
            <div class="group bg-white/80 backdrop-blur-md rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 p-7 border border-white/50 hover:border-purple-300 transform hover:-translate-y-1">
                <div class="flex justify-between items-start mb-4 gap-4">
                    <div class="flex-1">
                        <a href="{{ route('threads.show', $thread) }}" class="text-2xl font-bold text-gray-900 hover:text-transparent hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 hover:bg-clip-text transition group-hover:text-transparent group-hover:bg-gradient-to-r group-hover:from-purple-600 group-hover:to-pink-600 group-hover:bg-clip-text">
                            {{ $thread->title }}
                        </a>
                        <div class="flex items-center gap-4 mt-3 text-sm text-gray-600 flex-wrap">
                            <span class="flex items-center">
                                <span class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white text-xs font-bold mr-2 shadow-md">
                                    {{ strtoupper(substr($thread->author->name, 0, 1)) }}
                                </span>
                                <strong class="text-gray-900">{{ $thread->author->name }}</strong>
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                                {{ $thread->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <span class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-500 to-purple-500 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-md">
                            <i class="fas fa-comments"></i> {{ $thread->comments->count() }}
                        </span>
                    </div>
                </div>

                <p class="text-gray-700 mb-4 line-clamp-2 leading-relaxed text-base">
                    {{ substr($thread->content, 0, 250) }}{{ strlen($thread->content) > 250 ? '...' : '' }}
                </p>

                @if($thread->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $thread->image) }}" alt="{{ $thread->title }}" class="w-full rounded-lg shadow-md h-48 object-cover">
                    </div>
                @endif

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="{{ route('threads.show', $thread) }}" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-bold group-hover:translate-x-2 transition duration-300">
                        <span>Baca Selengkapnya</span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <form method="POST" action="{{ route('threads.destroy', $thread) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-md p-16 text-center border border-white/50">
                <div class="text-7xl mb-6 animate-bounce">📝</div>
                <p class="text-2xl text-gray-900 font-bold mb-3">Belum ada thread</p>
                <p class="text-gray-600 mb-8 text-lg">Jadilah yang pertama membuat thread diskusi dan mulai percakapan!</p>
                @auth
                    <a href="{{ route('threads.create') }}" class="inline-block bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-4 px-8 rounded-xl hover:from-purple-700 hover:to-pink-700 transition transform hover:scale-105 duration-300 shadow-lg">
                        <i class="fas fa-plus-circle mr-2"></i>Buat Thread Sekarang
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-4 px-8 rounded-xl hover:from-purple-700 hover:to-pink-700 transition transform hover:scale-105 duration-300 shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login untuk Membuat Thread
                    </a>
                @endauth
            </div>
        @endforelse

        <!-- Pagination -->
        @if($threads->hasPages())
            <div class="flex justify-center pt-8">
                {{ $threads->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
