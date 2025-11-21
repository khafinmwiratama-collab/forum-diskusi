<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Forum Diskusi Pemrograman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .navbar-gradient {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 249, 250, 0.95) 100%);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        
        .btn-primary-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a3d94 100%);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar-gradient sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/gades-logo.svg') }}" alt="Gades Team" class="h-10 w-10 rounded-lg transition hover:scale-110 duration-300">
                    <a href="{{ route('threads.index') }}" class="text-xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent hover:opacity-80 transition">Gades Team</a>
                </div>

                <div class="hidden md:flex items-center space-x-6">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-purple-600 transition font-medium flex items-center gap-2">
                                <i class="fas fa-chart-line"></i> Dashboard
                            </a>
                        @endif
                        <div class="h-8 w-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-sm cursor-pointer transition hover:shadow-lg">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-5 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 transition font-medium text-sm">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-purple-600 transition font-medium">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary-gradient text-white rounded-lg px-6 py-2 font-medium text-sm">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if($message = Session::get('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-gradient-to-r from-green-400 to-emerald-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center gap-3 animate-pulse">
                <i class="fas fa-check-circle text-lg"></i>
                <span>{{ $message }}</span>
            </div>
        </div>
    @endif

    @if($message = Session::get('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-gradient-to-r from-red-400 to-rose-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center gap-3 animate-pulse">
                <i class="fas fa-exclamation-circle text-lg"></i>
                <span>{{ $message }}</span>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-20 bg-white/30 backdrop-blur-md border-t border-white/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="font-bold text-gray-900 mb-4">Tentang Kami</h3>
                    <p class="text-gray-600 text-sm">Forum diskusi terpercaya untuk developer Indonesia berbagi pengetahuan dan pengalaman.</p>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-4">Fitur</h3>
                    <ul class="text-gray-600 text-sm space-y-2">
                        <li><a href="#" class="hover:text-purple-600 transition">Diskusi Topik</a></li>
                        <li><a href="#" class="hover:text-purple-600 transition">Admin Panel</a></li>
                        <li><a href="#" class="hover:text-purple-600 transition">Moderasi</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-4">Komunitas</h3>
                    <ul class="text-gray-600 text-sm space-y-2">
                        <li><a href="#" class="hover:text-purple-600 transition">Forum</a></li>
                        <li><a href="#" class="hover:text-purple-600 transition">Panduan</a></li>
                        <li><a href="#" class="hover:text-purple-600 transition">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-4">Ikuti Kami</h3>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg flex items-center justify-center hover:scale-110 transition">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg flex items-center justify-center hover:scale-110 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-br from-pink-500 to-pink-600 text-white rounded-lg flex items-center justify-center hover:scale-110 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            <hr class="border-gray-300">
            <p class="text-center text-gray-600 mt-8">© 2025 Forum Diskusi Pemrograman. Dibuat dengan <i class="fas fa-heart text-red-500"></i> oleh Kelompok GADES.</p>
        </div>
    </footer>
</body>
</html>
