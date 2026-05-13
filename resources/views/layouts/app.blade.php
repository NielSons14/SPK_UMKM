<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div class="flex min-h-screen bg-gray-100">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white">

            <div class="p-6 text-2xl font-bold border-b border-gray-700">
                SPK UMKM
            </div>

            <nav class="mt-6 space-y-2">

                <a href="/dashboard" class="block py-3 px-5 rounded hover:bg-gray-700 transition">
                    Dashboard
                </a>

                <a href="{{ route('produk.index') }}" class="block py-3 px-5 rounded hover:bg-gray-700 transition">
                    Produk
                </a>

                <a href="{{ route('kriteria.index') }}" class="block py-3 px-5 rounded hover:bg-gray-700 transition">
                    Kriteria
                </a>

                <a href="{{ route('perhitungan.index') }}" class="block py-3 px-5 rounded hover:bg-gray-700 transition">
                    Detail Perhitungan
                </a>

                <a href="{{ route('ranking.index') }}" class="block py-3 px-5 rounded hover:bg-gray-700 transition">
                    Hasil SPK
                </a>

                <form method="POST" action="{{ route('logout') }}" class="pt-5 border-t border-gray-700">
                    @csrf
                    <button class="w-full text-left py-3 px-6 rounded hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>

            </nav>

        </aside>

        <!-- Content -->
        <main class="flex-1 p-8">

            {{ $slot }}

        </main>

    </div>

</body>

</html>