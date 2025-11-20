<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Forum Diskusi Pemrograman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Flash Messages -->
    @if($message = Session::get('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative max-w-7xl mx-auto my-4">
            {{ $message }}
        </div>
    @endif

    @if($message = Session::get('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative max-w-7xl mx-auto my-4">
            {{ $message }}
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
</body>
</html>
