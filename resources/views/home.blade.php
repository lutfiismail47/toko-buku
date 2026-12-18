@extends('layouts.app')

@section('title', 'Beranda - Pustaka Ilmu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">

    {{-- 1. HERO BANNER PROMO --}}
    <div class="relative bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 rounded-2xl overflow-hidden shadow-lg text-white">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center p-8 md:p-12 gap-6">
            <div class="space-y-4 z-10">
                <span class="inline-block bg-white/20 backdrop-blur-sm text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full">
                    Pustaka Ilmu
                </span>
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight">
                    DISKON 20%
                </h1>
                <p class="text-blue-100 text-sm md:text-base flex flex-wrap items-center gap-2">
                    <span class="font-medium text-white">Buku Fiksi</span>
                    <span>•</span>
                    <span>📅 Berlaku sampai <strong class="text-white">30 November</strong></span>
                </p>
                <div class="pt-2">
                    <a href="{{ route('catalog', ['category' => 'fiksi']) }}" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold px-6 py-3 rounded-xl shadow transition">
                        🛒 Belanja Sekarang! &rsaquo;
                    </a>
                </div>
            </div>
            <div class="hidden md:flex justify-end">
                <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=600&q=80" 
                     alt="Promo Buku Fiksi" 
                     class="w-72 h-52 object-cover rounded-xl shadow-md rotate-2 border-4 border-white/20">
            </div>
        </div>
    </div>

    {{-- 2. KATEGORI --}}
    <section class="space-y-4">
        <h2 class="text-xl font-bold text-slate-800">Kategori</h2>
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $cat)
                <a href="{{ route('catalog', ['category' => $cat->slug]) }}" 
                   class="flex items-center gap-2 bg-white hover:bg-blue-50 border border-slate-200 hover:border-blue-300 text-slate-700 hover:text-blue-600 px-4 py-2.5 rounded-xl text-sm font-medium shadow-sm transition">
                    <span>{{ $cat->icon }}</span>
                    <span>{{ $cat->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 3. BUKU TERBARU --}}
    <section id="katalog" class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-800">Buku Terbaru</h2>
            <a href="{{ route('catalog') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat semua &rsaquo;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($latestBooks as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>
    </section>

    {{-- 4. BUKU TERLARIS (BEST SELLERS) --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-800">Buku Terlaris</h2>
            <a href="{{ route('catalog') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat semua &rsaquo;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($bestSellers as $index => $book)
                <x-book-card :book="$book" :rank="$index + 1" />
            @endforeach
        </div>
    </section>

</div>
@endsection