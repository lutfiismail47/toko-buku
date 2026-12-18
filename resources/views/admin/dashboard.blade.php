<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pustaka Ilmu</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&family=Patrick+Hand&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#EEF0F3] text-[#1B2230] font-['IBM_Plex_Sans',sans-serif] flex flex-col md:flex-row">

    {{-- Sidebar sesuai Gambar 5.12 --}}
    <aside class="w-full md:w-56 bg-white border-b md:border-b-0 md:border-r border-[#8F98A6] p-4 flex flex-col justify-between">
        <div>
            <div class="mb-6">
                <p class="font-semibold text-base text-[#1B2230]">Pustaka Ilmu</p>
                <p class="font-['IBM_Plex_Mono',monospace] text-xs text-[#5F6B7C]">Admin</p>
            </div>
            <nav class="flex md:flex-col gap-1 overflow-x-auto" aria-label="Menu Admin">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded text-sm font-medium border-l-4 border-[#2F5BEA] bg-[#DFE7FD] text-[#1B2230]">
                    Dashboard
                </a>
                <a href="#" class="px-3 py-2 rounded text-sm text-[#5F6B7C] hover:bg-[#EEF0F3]">Buku</a>
                <a href="#" class="px-3 py-2 rounded text-sm text-[#5F6B7C] hover:bg-[#EEF0F3]">Kategori</a>
                <a href="#" class="px-3 py-2 rounded text-sm text-[#5F6B7C] hover:bg-[#EEF0F3]">Pesanan</a>
                <a href="#" class="px-3 py-2 rounded text-sm text-[#5F6B7C] hover:bg-[#EEF0F3]">Pelanggan</a>
            </nav>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST" class="mt-6">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 rounded text-sm font-medium text-[#9A5B00] hover:bg-[#FBEBC8] cursor-pointer">
                Keluar
            </button>
        </form>
    </aside>

    {{-- Konten Utama --}}
    <main class="flex-1 p-6">
        <h1 class="font-['Patrick_Hand',cursive] text-3xl mb-1">Dashboard</h1>
        <p class="text-sm text-[#5F6B7C]">
            Selamat datang, {{ Auth::guard('admin')->user()->name }}.
        </p>
    </main>

</body>
</html>
