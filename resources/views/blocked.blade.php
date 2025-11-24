<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Diblokir - Forum Diskusi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-red-50 to-pink-50">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full">
            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 text-center">
                <!-- Icon -->
                <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M13.477 14.89A6 6 0 0 1 5.11 6.524a6 6 0 0 1 8.367 8.366zM9 17a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm3.707-9.293a1 1 0 0 0-1.414-1.414L9 8.586 7.707 7.293a1 1 0 0 0-1.414 1.414L7.586 9l-1.293 1.293a1 1 0 1 0 1.414 1.414L9 10.414l1.293 1.293a1 1 0 0 0 1.414-1.414L10.414 9l1.293-1.293z" clip-rule="evenodd" />
                    </svg>
                </div>

                <!-- Title -->
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Akun Anda Diblokir</h1>
                <p class="text-gray-600 mb-6">Maaf, akun Anda telah diblokir oleh administrator. Anda tidak dapat mengakses platform ini.</p>

                <!-- Message -->
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded mb-8 text-left">
                    <p class="text-red-800 text-sm">
                        <strong>Alasan:</strong> Pelanggaran kebijakan komunitas atau peraturan forum.
                    </p>
                    <p class="text-red-700 text-sm mt-2">
                        Jika Anda merasa ini adalah kesalahan, silakan hubungi administrator forum.
                    </p>
                </div>

                <!-- Info -->
                <div class="space-y-3 mb-8">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-600">
                            <span class="font-semibold text-gray-900">Email Akun:</span><br>
                            {{ Auth::user()->email }}
                        </p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-600">
                            <span class="font-semibold text-gray-900">Diblokir Sejak:</span><br>
                            {{ Auth::user()->updated_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>

                <!-- Button -->
                <div class="space-y-3">
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-pink-600 text-white font-bold py-3 rounded-lg hover:from-red-700 hover:to-pink-700 transition">
                            Logout
                        </button>
                    </form>
                    <a href="/" class="block w-full bg-gray-200 text-gray-900 font-bold py-3 rounded-lg hover:bg-gray-300 transition text-center">
                        Kembali ke Beranda
                    </a>
                </div>

                <!-- Support -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="text-xs text-gray-500 mb-3">Butuh Bantuan?</p>
                    <p class="text-sm text-gray-600">
                        Hubungi: <a href="mailto:admin@gadesforumdiskusi.com" class="text-blue-600 hover:text-blue-700 font-semibold">admin@gadesforumdiskusi.com</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
