<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Diskusi Pemrograman - Komunitas Developer Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
    <!-- Navigation -->
    <nav class="bg-black/20 backdrop-blur-md border-b border-white/10 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/gades-logo.svg') }}" alt="Gades Team" class="h-10 w-10 rounded-lg">
                    <span class="text-xl font-bold text-white">Gades Team</span>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('threads.index') }}" class="text-white hover:text-blue-400 transition">Threads</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-blue-400 transition">Login</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 via-purple-500/10 to-pink-500/10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32 relative">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="space-y-8">
                    <div>
                        <h1 class="text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">
                            Komunitas Developer <span class="bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Indonesia</span>
                        </h1>
                        <p class="text-lg text-gray-300 mb-4">
                            Bergabunglah dengan ribuan developer Indonesia untuk berdiskusi tentang pemrograman, berbagi pengetahuan, dan tumbuh bersama.
                        </p>
                        <p class="text-gray-400">
                            Forum diskusi yang aman, produktif, dan ramah untuk semua level developer - dari pemula hingga expert.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        @auth
                            <a href="{{ route('threads.index') }}" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-500 text-white rounded-lg font-semibold hover:shadow-lg hover:shadow-blue-500/50 transition transform hover:scale-105">
                                Mulai Berdiskusi
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-500 text-white rounded-lg font-semibold hover:shadow-lg hover:shadow-blue-500/50 transition transform hover:scale-105 text-center">
                                Daftar Sekarang
                            </a>
                            <a href="{{ route('login') }}" class="px-8 py-4 border-2 border-white text-white rounded-lg font-semibold hover:bg-white hover:text-slate-900 transition">
                                Login
                            </a>
                        @endauth
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 pt-8 border-t border-white/10">
                        <div>
                            <p class="text-3xl font-bold text-blue-400">1000+</p>
                            <p class="text-gray-400">Anggota Aktif</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-purple-400">500+</p>
                            <p class="text-gray-400">Thread Diskusi</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-pink-400">5000+</p>
                            <p class="text-gray-400">Komentar</p>
                        </div>
                    </div>
                </div>

                <!-- Right - Illustration Area -->
                <div class="relative hidden lg:block">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-600 rounded-3xl blur-3xl opacity-20"></div>
                    <div class="relative bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-8 border border-white/10">
                        <div class="space-y-4">
                            <!-- Chat Bubble 1 -->
                            <div class="bg-blue-500/20 border border-blue-400/30 rounded-lg p-4">
                                <p class="text-sm text-gray-300">Bagaimana cara belajar Laravel dengan efektif?</p>
                            </div>
                            <!-- Chat Bubble 2 -->
                            <div class="bg-purple-500/20 border border-purple-400/30 rounded-lg p-4 ml-8">
                                <p class="text-sm text-gray-300">Ada beberapa langkah yang bisa Anda ikuti...</p>
                            </div>
                            <!-- Chat Bubble 3 -->
                            <div class="bg-blue-500/20 border border-blue-400/30 rounded-lg p-4">
                                <p class="text-sm text-gray-300">Terima kasih atas tipsnya!</p>
                            </div>
                            <!-- Chat Bubble 4 -->
                            <div class="bg-green-500/20 border border-green-400/30 rounded-lg p-4 ml-8">
                                <p class="text-sm text-gray-300">✓ Sama-sama! Semoga sukses belajarnya</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-white text-center mb-16">Fitur Unggulan</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-lg p-6 border border-white/10 hover:border-blue-500/50 transition">
                    <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">💬</span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Diskusi Interaktif</h3>
                    <p class="text-gray-400">Tanya jawab langsung dengan developer lain dalam komunitas</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-lg p-6 border border-white/10 hover:border-purple-500/50 transition">
                    <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">🔒</span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Aman & Terpercaya</h3>
                    <p class="text-gray-400">Perlindungan XSS, CSRF, dan validasi server-side ketat</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-lg p-6 border border-white/10 hover:border-pink-500/50 transition">
                    <div class="w-12 h-12 bg-pink-500/20 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">🎯</span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Moderasi Ketat</h3>
                    <p class="text-gray-400">Admin team siap menjaga kualitas diskusi</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-lg p-6 border border-white/10 hover:border-green-500/50 transition">
                    <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-2xl">📈</span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Berkembang Bersama</h3>
                    <p class="text-gray-400">Pelajari hal baru dari pengalaman developer lain</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-12 text-center">
                <h2 class="text-3xl font-bold text-white mb-4">Siap Bergabung?</h2>
                <p class="text-lg text-blue-100 mb-8">Daftarkan akun Anda hari ini dan mulai berinteraksi dengan ribuan developer Indonesia</p>
                @guest
                    <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition">
                        Buat Akun Gratis
                    </a>
                @else
                    <a href="{{ route('threads.index') }}" class="inline-block px-8 py-3 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition">
                        Jelajahi Forum
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black/50 border-t border-white/10 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-white font-bold mb-4">Forum Diskusi</h3>
                    <p class="text-gray-400 text-sm">Komunitas developer Indonesia yang terpercaya dan interaktif.</p>
                </div>
                <div>
                    <h3 class="text-white font-bold mb-4">Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('threads.index') }}" class="text-gray-400 hover:text-white transition">Threads</a></li>
                        <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition">Login</a></li>
                        <li><a href="{{ route('register') }}" class="text-gray-400 hover:text-white transition">Register</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-bold mb-4">Kategori</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Web Development</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Mobile Apps</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">General</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-bold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="mailto:info@forum.local" class="text-gray-400 hover:text-white transition">info@forum.local</a></li>
                        <li class="text-gray-400">Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 pt-8 text-center text-gray-400 text-sm">
                <p>© 2025 Forum Diskusi Pemrograman. Kelompok GADES.</p>
            </div>
        </div>
    </footer>
</body>
</html>
