<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>NugasYUK! - Manajemen Tugas Cerdas</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Menambahkan font Inter sebagai font default */
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Header / Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('homepages.index') }}" class="text-2xl font-bold text-sky-500">
                NugasYUK!
            </a>
            <div class="space-x-4">
                <a href="{{ route('homepages.index') }}" class="text-gray-600 hover:text-sky-500 transition">Home</a>
                <a href="#" class="text-gray-600 hover:text-sky-500 transition">Fitur</a>
                <a href="#" class="text-gray-600 hover:text-sky-500 transition">Tentang</a>
                <a href="#"
                    class="bg-sky-500 hover:bg-sky-600 text-white font-semibold px-4 py-2 rounded-lg shadow-md transition">
                    Login
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Content akan diisi oleh view lain -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="container mx-auto px-6 py-8 text-center">
            <p>&copy; {{ date('Y') }} NugasYUK!. All Rights Reserved.</p>
            <p class="text-gray-400 mt-2">Dibuat untuk membantu manajemen tugas Anda.</p>
        </div>
    </footer>

</body>

</html>
