@extends('layouts.app')

@section('title', 'Katalog Buku - Pustaka Ilmu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Judul Halaman --}}
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Katalog Buku</h1>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">

        {{-- SIDEBAR FILTER (KIRI) --}}
        <aside class="lg:col-span-1 bg-white border border-gray-200 p-5">
            <form action="{{ route('catalog') }}" method="GET" id="filterForm" data-live-search class="space-y-5">
                
                {{-- Input Judul / Penulis --}}
                <div>
                    <label for="search" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                        JUDUL / PENULIS
                    </label>
                    <input type="text" 
                           name="search" 
                           id="search" 
                           value="{{ request('search') }}"
                           placeholder="Ketik kata kunci"
                           class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-gray-500">
                </div>

                {{-- Dropdown Kategori --}}
                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                        KATEGORI
                    </label>
                    <select name="category" 
                            id="category" 
                            onchange="document.getElementById('filterForm').dispatchEvent(new Event('submit', { cancelable: true }))"
                            class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:border-gray-500">
                        <option value="">Semua kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Dropdown Urutkan --}}
                <div>
                    <label for="sort" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                        URUTKAN
                    </label>
                    <select name="sort" 
                            id="sort" 
                            onchange="document.getElementById('filterForm').dispatchEvent(new Event('submit', { cancelable: true }))"
                            class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:border-gray-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Judul (A - Z)</option>
                    </select>
                </div>

                {{-- Checkbox Hanya yang tersedia --}}
                <div class="pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-gray-700">
                        <input type="checkbox" 
                               name="available" 
                               value="1" 
                               {{ request('available') ? 'checked' : '' }}
                               onchange="document.getElementById('filterForm').dispatchEvent(new Event('submit', { cancelable: true }))"
                               class="w-4 h-4 border-gray-300 text-gray-800 focus:ring-0">
                        <span>Hanya yang tersedia</span>
                    </label>
                </div>

                {{-- Tombol Hapus Filter --}}
                <div class="pt-1">
                    <a href="{{ route('catalog') }}" 
                       class="block w-full text-center border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm font-medium py-2 transition">
                        Hapus filter
                    </a>
                </div>

            </form>
        </aside>

        {{-- GRID BUKU (KANAN) --}}
        <div id="live-search-results" class="lg:col-span-3 space-y-4">
            <p class="text-xs font-mono text-gray-500">
                {{ $books->count() }} buku ditemukan
            </p>

            @if($books->isEmpty())
                <div class="bg-white border border-gray-200 p-12 text-center space-y-3">
                    <p class="text-gray-600 font-medium">Tidak ada buku yang cocok dengan filter pencarianmu.</p>
                    <a href="{{ route('catalog') }}" class="inline-block text-sm text-blue-600 hover:underline">
                        Reset pencarian
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($books as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection