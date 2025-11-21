@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 w-80 h-80 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <div class="w-full max-w-md relative z-10">
        <!-- Card -->
        <div class="bg-white/10 backdrop-blur-xl rounded-2xl shadow-2xl p-8 border border-white/20">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-500 rounded-2xl mb-6 shadow-lg">
                    <img src="{{ asset('images/gades-logo.svg') }}" alt="Gades Team" class="h-16 w-16">
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Bergabunglah Sekarang</h1>
                <p class="text-gray-300 text-sm">Buat akun Gades Team Anda dengan mudah</p>
            </div>

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-white mb-2">Nama Lengkap</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-white placeholder-gray-400 @error('name') border-red-500 ring-2 ring-red-500 @enderror"
                           placeholder="Nama lengkap Anda"
                           value="{{ old('name') }}" 
                           required>
                    @error('name')
                        <p class="text-red-400 text-sm mt-2 flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-white mb-2">Email</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-white placeholder-gray-400 @error('email') border-red-500 ring-2 ring-red-500 @enderror"
                           placeholder="email@example.com"
                           value="{{ old('email') }}" 
                           required>
                    @error('email')
                        <p class="text-red-400 text-sm mt-2 flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-white mb-2">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-white placeholder-gray-400 @error('password') border-red-500 ring-2 ring-red-500 @enderror"
                           placeholder="••••••••"
                           required>
                    <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                        <i class="fas fa-info-circle"></i> Minimal 6 karakter
                    </p>
                    @error('password')
                        <p class="text-red-400 text-sm mt-2 flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Confirmation Field -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-white mb-2">Konfirmasi Password</label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-white placeholder-gray-400"
                           placeholder="••••••••"
                           required>
                </div>

                <!-- Register Button -->
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold py-3 rounded-xl hover:from-blue-700 hover:to-purple-700 transition duration-200 transform hover:scale-105 shadow-lg flex items-center justify-center gap-2 mt-6">
                    <i class="fas fa-user-plus"></i> Buat Akun
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center gap-3 my-5">
                <div class="flex-1 h-px bg-white/20"></div>
                <span class="text-gray-400 text-sm">atau</span>
                <div class="flex-1 h-px bg-white/20"></div>
            </div>

            <!-- Login Link -->
            <p class="text-center text-gray-300 text-sm">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 font-bold transition">Login di sini</a>
            </p>
        </div>

        <!-- Footer Text -->
        <p class="text-center text-gray-400 text-xs mt-8">
            <i class="fas fa-shield-alt mr-2"></i>Data Anda dilindungi dengan enkripsi tingkat enterprise
        </p>
    </div>
</div>

<style>
    @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    
    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>
@endsection
