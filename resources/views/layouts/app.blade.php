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
                    <a href="{{ route('about') }}"
                        class="{{ request()->routeIs('about') ? 'border-b-2 border-slate-900 font-semibold text-slate-900' : 'text-gray-600 hover:text-slate-900' }} pb-1">
                        Kontak & Tentang
                    </a>
                </nav>
            </div>

            {{-- Search Bar Tengah + Dropdown Live Search --}}
            <div class="hidden sm:block relative flex-1 max-w-md" id="nav-search-wrapper">
                <form action="{{ route('catalog') }}" method="GET" class="flex w-full">
                    <input type="text" 
                           id="nav-search-input"
                           name="search" 
                           value="{{ request('search') }}"
                           autocomplete="off"
                           placeholder="Cari judul atau penulis" 
                           class="w-full border border-gray-300 border-r-0 px-3.5 py-1.5 text-sm text-gray-800 focus:outline-none focus:border-gray-500">
                    <button type="submit" 
                            class="border border-gray-300 bg-white hover:bg-gray-100 px-4 py-1.5 text-sm font-medium text-gray-700 transition">
                        Cari
                    </button>
                </form>

                {{-- Kotak Hasil Dropdown --}}
                <div id="nav-search-dropdown"
                     class="hidden absolute left-0 right-0 top-full mt-1 bg-white border border-gray-200 shadow-lg z-50 divide-y divide-gray-100 max-h-96 overflow-y-auto">
                </div>
            </div>

            {{-- Tombol Aksi Kanan --}}
            <div class="flex items-center gap-2.5 text-sm">
                @php
                    $cartCount = auth()->check()
                        ? \App\Models\CartItem::where('user_id', auth()->id())->sum('qty')
                        : 0;
                @endphp
                <a href="{{ route('cart.index') }}" class="border border-gray-300 hover:bg-gray-50 px-3 py-1.5 font-medium text-gray-700 flex items-center gap-1.5 transition">
                    <span>Keranjang</span>
                    <span class="bg-slate-900 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">{{ $cartCount }}</span>
                </a>

                @auth
                    <a href="{{ route('orders.index') }}" class="hidden lg:inline-block border border-gray-300 hover:bg-gray-50 px-3 py-1.5 font-medium text-gray-700 transition">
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

    <script src="{{ asset('js/live-search.js') }}"></script>

    {{-- Script Dropdown Live Search Navbar --}}
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const wrapper = document.getElementById('nav-search-wrapper');
        const input = document.getElementById('nav-search-input');
        const dropdown = document.getElementById('nav-search-dropdown');
        if (!input || !dropdown) return;

        let timer = null;

        input.addEventListener('input', () => {
            clearTimeout(timer);
            const q = input.value.trim();

            if (q.length < 1) {
                dropdown.classList.add('hidden');
                dropdown.innerHTML = '';
                return;
            }

            timer = setTimeout(async () => {
                try {
                    const res = await fetch(`{{ route('search.suggest') }}?q=${encodeURIComponent(q)}`);
                    const books = await res.json();

                    if (!books.length) {
                        dropdown.innerHTML = `<div class="px-4 py-3 text-xs text-gray-500">Tidak ada buku ditemukan untuk "${q}"</div>`;
                        dropdown.classList.remove('hidden');
                        return;
                    }

                    dropdown.innerHTML = books.map(book => `
                        <a href="${book.url}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 transition">
                            ${book.cover_url
                                ? `<img src="${book.cover_url}" alt="${book.title}" class="w-9 h-12 object-cover border border-gray-200 shrink-0">`
                                : `<div class="w-9 h-12 bg-gray-100 border border-gray-200 flex items-center justify-center text-[9px] text-gray-400 shrink-0">No img</div>`
                            }
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-800 truncate">${book.title}</p>
                                <p class="text-xs text-gray-500 truncate">${book.author}</p>
                                <p class="text-xs font-medium text-blue-600 mt-0.5">${book.price_formatted}</p>
                            </div>
                        </a>
                    `).join('') + `
                        <a href="{{ route('catalog') }}?search=${encodeURIComponent(q)}"
                           class="block text-center text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-gray-50 py-2.5">
                            Lihat semua hasil untuk "${q}" &rsaquo;
                        </a>
                    `;
                    dropdown.classList.remove('hidden');
                } catch (err) {
                    console.error('Navbar search error:', err);
                }
            }, 300);
        });

        // Tutup dropdown kalau klik di luar search bar
        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    });
    </script>
</body>
</html>