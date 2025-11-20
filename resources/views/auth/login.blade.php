@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <!-- Logo -->
            <div class="text-center mb-8">
                <img src="{{ asset('images/gades-logo.svg') }}" alt="Gades Team" class="h-16 w-16 rounded-lg mx-auto mb-4">
                <h1 class="text-3xl font-bold text-gray-900">Login</h1>
                <p class="text-gray-600 text-sm mt-2">Selamat datang kembali ke Gades Team</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('email') border-red-500 ring-2 ring-red-200 @enderror"
                           placeholder="email@example.com"
                           value="{{ old('email') }}" 
                           required>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('password') border-red-500 ring-2 ring-red-200 @enderror"
                           placeholder="••••••••"
                           required>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Login Button -->
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-2.5 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition duration-200">
                    Login
                </button>
            </form>

            <!-- Register Link -->
            <p class="text-center text-gray-600 mt-6 text-sm">
                Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
