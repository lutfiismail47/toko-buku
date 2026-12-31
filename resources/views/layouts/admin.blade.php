<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Pustaka Ilmu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">

    <div class="flex flex-1 max-w-7xl w-full mx-auto px-4 py-8 gap-8">
        {{-- Sidebar Kiri --}}
        <aside class="w-56 shrink-0">
            <div class="bg-white border border-gray-300 p-5 sticky top-8">
                <div class="mb-6">
                    <h1 class="text-xl font-bold text-slate-900">Pustaka Ilmu</h1>
                    <p class="text-xs text-gray-500">Admin</p>
                </div>

                <nav class="space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                       class="block px-3 py-2 border-l-4 transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-200 border-slate-900 font-semibold text-slate-900' : 'border-transparent text-gray-700 hover:bg-gray-100' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.books.index') }}"
                       class="block px-3 py-2 border-l-4 transition {{ request()->routeIs('admin.books.*') ? 'bg-slate-200 border-slate-900 font-semibold text-slate-900' : 'border-transparent text-gray-700 hover:bg-gray-100' }}">
                        Buku
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="block px-3 py-2 border-l-4 transition {{ request()->routeIs('admin.categories.*') ? 'bg-slate-200 border-slate-900 font-semibold text-slate-900' : 'border-transparent text-gray-700 hover:bg-gray-100' }}">
                        Kategori
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 border-l-4 border-transparent text-gray-700 hover:bg-gray-100 transition">
                        Pesanan
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="block px-3 py-2 border-l-4 border-transparent text-gray-700 hover:bg-gray-100 transition">
                        Pelanggan
                    </a>
                </nav>

                <div class="mt-6 pt-4 border-t border-gray-200">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-1.5 text-sm font-medium text-amber-700 hover:text-amber-900 transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <main class="flex-1 min-w-0">
            @yield('content')
        </main>
    </div>

    <footer class="max-w-7xl w-full mx-auto px-4 py-4 border-t border-dashed border-gray-300 text-xs text-gray-500">
        Copyright &copy; 2026
    </footer>
    <script src="{{ asset('js/live-search.js') }}"></script>
</body>
</html>