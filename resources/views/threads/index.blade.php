@extends('layouts.app')

@section('title', 'Daftar Thread')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
            @auth
                <a href="{{ route('threads.create') }}" class="block w-full bg-blue-600 text-white font-semibold py-3 rounded-lg text-center hover:bg-blue-700 transition mb-4">
                    + Buat Thread Baru
                </a>
                <div class="text-sm text-gray-600">
                    <p class="font-semibold text-gray-900 mb-2">Informasi Akun</p>
                    <p>Nama: {{ Auth::user()->name }}</p>
                    <p>Email: {{ Auth::user()->email }}</p>
                    @if(Auth::user()->isAdmin())
                        <p class="mt-2"><span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">ADMIN</span></p>
                    @endif
                </div>
            @else
                <div class="text-center">
                    <p class="text-gray-600 mb-4">Silakan login untuk membuat thread</p>
                    <a href="{{ route('login') }}" class="block w-full bg-blue-600 text-white font-semibold py-3 rounded-lg text-center hover:bg-blue-700 transition mb-2">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="block w-full bg-gray-200 text-gray-900 font-semibold py-3 rounded-lg text-center hover:bg-gray-300 transition">
                        Daftar
                    </a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-3 space-y-4">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Daftar Thread Diskusi</h1>
            <p class="text-gray-600">Diskusikan tentang pemrograman dan berbagi pengetahuan dengan komunitas</p>
        </div>

        @forelse($threads as $thread)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <a href="{{ route('threads.show', $thread) }}" class="text-xl font-bold text-gray-900 hover:text-blue-600 transition">
                            {{ $thread->title }}
                        </a>
                        <p class="text-gray-600 text-sm mt-1">
                            Dibuat oleh <span class="font-semibold">{{ $thread->author->name }}</span> 
                            <span class="text-gray-500">{{ $thread->created_at->diffForHumans() }}</span>
                        </p>
                    </div>
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $thread->comments->count() }} Komentar
                    </span>
                </div>

                <p class="text-gray-700 mb-4 line-clamp-2">
                    {{ substr($thread->content, 0, 200) }}...
                </p>

                <a href="{{ route('threads.show', $thread) }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                    Baca Selengkapnya →
                </a>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <p class="text-gray-600">Belum ada thread. Jadilah yang pertama membuat thread!</p>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $threads->links() }}
        </div>
    </div>
</div>
@endsection
