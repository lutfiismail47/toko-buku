@extends('layouts.app')

@section('title', $book->title . ' - Pustaka Ilmu')

@section('content')
@php
    $coverUrl = null;
    if ($book->cover) {
        if (\Illuminate\Support\Str::startsWith($book->cover, ['http://', 'https://'])) {
            $coverUrl = $book->cover;
        } elseif (file_exists(public_path($book->cover))) {
            $coverUrl = asset($book->cover);
        } else {
            $coverUrl = asset('storage/' . $book->cover);
        }
    }

    $terbitParts = [];
    if (!empty($book->published_year ?? $book->year ?? null)) {
        $terbitParts[] = $book->published_year ?? $book->year;
    }
    if (!empty($book->pages ?? null)) {
        $terbitParts[] = $book->pages . ' halaman';
    }
    $terbitText = count($terbitParts) ? implode(' · ', $terbitParts) : '-';
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Notifikasi Sukses / Error --}}
    @if(session('success'))
        <div class="mb-5 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Breadcrumb --}}
    <nav class="text-xs font-mono text-gray-500 mb-6 flex flex-wrap items-center gap-1.5">
        <a href="{{ route('catalog') }}" class="text-blue-600 hover:underline">Katalog</a>
        <span>/</span>
        @if($book->category)
            <a href="{{ route('catalog', ['category' => $book->category->slug]) }}" class="hover:text-slate-900">
                {{ $book->category->name }}
            </a>
            <span>/</span>
        @endif
        <span class="text-slate-700">{{ $book->title }}</span>
    </nav>

    {{-- Section Utama: Cover Kiri & Info Kanan --}}
    <div class="flex flex-col md:flex-row gap-8 lg:gap-10 items-start">
        {{-- Cover Buku (Ukuran dikunci biar proporsional) --}}
        <div class="w-60 sm:w-72 shrink-0 mx-auto md:mx-0">
            <div class="aspect-[3/4] w-full overflow-hidden border border-gray-200 bg-gray-100 shadow-sm">
                @if($coverUrl)
                    <img src="{{ $coverUrl }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-sm text-gray-400">
                        Tidak ada cover
                    </div>
                @endif
            </div>
        </div>

        {{-- Info Buku Kanan --}}
        <div class="flex-1 min-w-0 w-full">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">{{ $book->title }}</h1>
            <p class="text-sm text-gray-500 mt-1">oleh {{ $book->author }}</p>

            <p class="text-2xl font-bold text-slate-900 mt-4">
                Rp {{ number_format($book->price, 0, ',', '.') }}
            </p>

            {{-- Tabel Spesifikasi Buku --}}
            <dl class="mt-5 grid grid-cols-[110px_1fr] gap-y-2.5 text-sm items-center">
                <dt class="text-xs font-mono uppercase text-gray-400">Penulis</dt>
                <dd class="text-slate-800">{{ $book->author }}</dd>

                <dt class="text-xs font-mono uppercase text-gray-400">Penerbit</dt>
                <dd class="text-slate-800">{{ $book->publisher ?? '-' }}</dd>

                <dt class="text-xs font-mono uppercase text-gray-400">Kategori</dt>
                <dd class="text-slate-800">
                    @if($book->category)
                        <a href="{{ route('catalog', ['category' => $book->category->slug]) }}" class="hover:text-blue-600 hover:underline">
                            {{ $book->category->name }}
                        </a>
                    @else
                        -
                    @endif
                </dd>

                <dt class="text-xs font-mono uppercase text-gray-400">Terbit</dt>
                <dd class="text-slate-800">{{ $terbitText }}</dd>

                <dt class="text-xs font-mono uppercase text-gray-400">Stok</dt>
                <dd>
                    @if($book->stock > 0)
                        <span class="inline-block text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5">
                            Tersedia {{ $book->stock }}
                        </span>
                    @else
                        <span class="inline-block text-xs font-medium text-red-700 bg-red-50 border border-red-200 px-2.5 py-0.5">
                            Stok habis
                        </span>
                    @endif
                </dd>
            </dl>

            {{-- Baris Jumlah & Tombol Aksi --}}
            @if($book->stock > 0)
                <form action="{{ route('cart.add', $book->id) }}" method="POST" class="mt-6 flex flex-wrap items-center gap-3">
                    @csrf
                    <div class="inline-flex items-center border border-gray-300 bg-white">
                        <button type="button"
                                id="qty-minus"
                                class="w-9 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition">
                            &minus;
                        </button>
                        <input type="number"
                               name="qty"
                               id="qty-input"
                               value="1"
                               min="1"
                               max="{{ $book->stock }}"
                               class="w-12 h-10 text-center text-sm font-medium text-slate-900 border-x border-gray-300 focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                        <button type="button"
                                id="qty-plus"
                                class="w-9 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition">
                            +
                        </button>
                    </div>

                    <button type="submit"
                            class="h-10 px-6 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition">
                        Tambah ke keranjang
                    </button>

                    <button type="submit"
                            name="buy_now"
                            value="1"
                            class="h-10 px-6 bg-white border border-gray-400 hover:bg-gray-50 text-slate-800 text-sm font-medium transition">
                        Beli sekarang
                    </button>
                </form>
            @else
                <div class="mt-6">
                    <button type="button"
                            disabled
                            class="h-10 px-6 bg-gray-100 border border-gray-200 text-gray-400 text-sm font-medium cursor-not-allowed">
                        Stok habis
                    </button>
                </div>
            @endif

            {{-- Kotak Sinopsis --}}
            <div class="mt-6 border border-dashed border-gray-300 bg-white p-4 sm:p-5">
                <h2 class="text-sm font-bold text-slate-900 mb-1.5">Sinopsis</h2>
                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $book->description ?: 'Belum ada sinopsis untuk buku ini.' }}</p>
            </div>
        </div>
    </div>

    {{-- Buku Serupa --}}
    @if($relatedBooks->count())
        <div class="mt-12 pt-8 border-t border-gray-200">
            <h2 class="text-xl font-bold text-slate-900 mb-5">Buku serupa</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                @foreach($relatedBooks as $related)
                    <x-book-card :book="$related" />
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- Script tombol - / + jumlah --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('qty-input');
    const minus = document.getElementById('qty-minus');
    const plus = document.getElementById('qty-plus');
    if (!input || !minus || !plus) return;

    const max = parseInt(input.getAttribute('max'), 10) || 1;

    minus.addEventListener('click', () => {
        const val = parseInt(input.value, 10) || 1;
        if (val > 1) input.value = val - 1;
    });

    plus.addEventListener('click', () => {
        const val = parseInt(input.value, 10) || 1;
        if (val < max) input.value = val + 1;
    });
});
</script>
@endsection