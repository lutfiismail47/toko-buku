<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pustaka Ilmu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-slate-800 flex flex-col min-h-screen">

    {{-- NAVBAR --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            
            {{-- Logo & Menu Kiri --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-slate-900">
                    <span class="text-2xl">📚</span>
                    <span>Pustaka Ilmu</span>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}" 
                       class="py-5 border-b-2 transition {{ request()->routeIs('home') ? 'border-slate-900 text-slate-900 font-semibold' : 'border-transparent text-gray-500 hover:text-slate-900' }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog') }}" 
                       class="py-5 border-b-2 transition {{ request()->routeIs('catalog') ? 'border-slate-900 text-slate-900 font-semibold' : 'border-transparent text-gray-500 hover:text-slate-900' }}">
                        Katalog
                    </a>
                    <a href="#" 
                       class="py-5 border-b-2 border-transparent text-gray-500 hover:text-slate-900 transition">
                        Kontak &amp; Tentang
                    </a>
                </nav>
            </div>

            {{-- Search Bar Tengah --}}
            <form action="{{ route('catalog') }}" method="GET" class="hidden sm:flex flex-1 max-w-md">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Cari judul atau penulis" 
                       class="w-full border border-gray-300 border-r-0 px-3.5 py-1.5 text-sm text-gray-800 focus:outline-none focus:border-gray-500">
                <button type="submit" 
                        class="border border-gray-300 bg-white hover:bg-gray-100 px-4 py-1.5 text-sm font-medium text-gray-700 transition">
                    Cari
                </button>
            </form>

            {{-- Tombol Aksi Kanan --}}
            <div class="flex items-center gap-2.5 text-sm">
                <a href="#" class="border border-gray-300 hover:bg-gray-50 px-3 py-1.5 font-medium text-gray-700 flex items-center gap-1.5 transition">
                    <span>Keranjang</span>
                    <span class="bg-slate-900 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">0</span>
                </a>

                @auth
                    <a href="#" class="hidden lg:inline-block border border-gray-300 hover:bg-gray-50 px-3 py-1.5 font-medium text-gray-700 transition">
                        Pesanan saya
                    </a>
                    <form action="{{ Route::has('logout') ? route('logout') : '#' }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-3.5 py-1.5 transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#' }}" class="border border-gray-300 hover:bg-gray-50 px-3.5 py-1.5 font-medium text-gray-700 transition">
                        Masuk
                    </a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-3.5 py-1.5 transition">
                        Daftar
                    </a>
                @endauth
            </div>

        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-xs text-gray-400">
            Copyright &copy; 2026 Pustaka Ilmu
        </div>
    </footer>

</body>
</html>