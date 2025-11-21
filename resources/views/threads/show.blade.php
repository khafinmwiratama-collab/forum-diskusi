@extends('layouts.app')

@section('title', $thread->title)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-3">
        <!-- Thread Detail -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $thread->title }}</h1>
                    <p class="text-gray-600">
                        Dibuat oleh <span class="font-semibold">{{ $thread->author->name }}</span>
                        <span class="text-gray-500">{{ $thread->created_at->format('d M Y H:i') }}</span>
                    </p>
                </div>
                @if(Auth::check() && Auth::user()->isAdmin())
                    <form method="POST" action="{{ route('threads.destroy', $thread) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus thread ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700 font-semibold text-sm">Hapus</button>
                    </form>
                @endif
            </div>

            <div class="prose prose-sm max-w-none">
                {!! nl2br(e($thread->content)) !!}
            </div>

            @if($thread->image)
                <div class="mt-6">
                    <img src="{{ asset('storage/' . $thread->image) }}" alt="{{ $thread->title }}" class="w-full rounded-lg shadow-md max-h-96 object-cover">
                </div>
            @endif
        </div>

        <!-- Comments Section -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Komentar ({{ $thread->comments->count() }})</h2>

            @auth
                <!-- Comment Form -->
                <div class="mb-8 p-4 bg-gray-50 rounded-lg">
                    <form method="POST" action="{{ route('threads.storeComment', $thread) }}">
                        @csrf
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tambahkan Komentar</label>
                        <textarea name="content" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('content') border-red-500 @enderror" placeholder="Tulis komentar Anda..." required></textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="mt-3 bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                            Posting Komentar
                        </button>
                    </form>
                </div>
            @else
                <div class="mb-8 p-4 bg-gray-50 rounded-lg text-center">
                    <p class="text-gray-600">
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Login</a> untuk menambahkan komentar
                    </p>
                </div>
            @endauth

            <!-- Comments List -->
            <div class="space-y-6">
                @forelse($thread->comments as $comment)
                    <div class="border-l-4 border-blue-300 pl-4 py-2">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $comment->author->name }}</p>
                                <p class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                            @if(Auth::check() && (Auth::user()->isAdmin() || Auth::id() === $comment->author_id))
                                <form method="POST" action="{{ route('threads.destroyComment', $comment) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus komentar ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-semibold">Hapus</button>
                                </form>
                            @endif
                        </div>
                        <p class="text-gray-700">{!! nl2br(e($comment->content)) !!}</p>
                    </div>
                @empty
                    <p class="text-gray-600 text-center py-4">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
            <p class="text-sm text-gray-600 font-semibold mb-4">Informasi Thread</p>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-500">Penulis</p>
                    <p class="font-semibold text-gray-900">{{ $thread->author->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Dibuat</p>
                    <p class="font-semibold text-gray-900">{{ $thread->created_at->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Total Komentar</p>
                    <p class="font-semibold text-gray-900">{{ $thread->comments->count() }}</p>
                </div>
            </div>

            <a href="{{ route('threads.index') }}" class="block mt-6 w-full text-center bg-gray-200 text-gray-900 font-semibold py-2 rounded-lg hover:bg-gray-300 transition">
                ← Kembali ke List
            </a>
        </div>
    </div>
</div>
@endsection
