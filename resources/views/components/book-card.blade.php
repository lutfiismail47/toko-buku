@props(['book', 'rank' => null])

@php
    $detailUrl = route('books.show', $book['id']);
@endphp

<div class="flex flex-col group">
    {{-- Nomor Peringkat (Khusus Buku Terlaris) --}}
    @if($rank)
        <span class="text-sm font-semibold text-gray-700 mb-1.5">#{{ $rank }}</span>
    @endif

    {{-- Cover Buku --}}
    <a href="{{ $detailUrl }}" class="block aspect-[3/4] w-full overflow-hidden border border-gray-200 bg-gray-100 mb-3">
        <img src="{{ $book['cover'] }}" 
             alt="{{ $book['title'] }}" 
             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
    </a>

    {{-- Info Buku --}}
    <div class="flex-1 flex flex-col justify-between space-y-2">
        <div>
            <h3 class="font-bold text-sm text-slate-900 line-clamp-1 group-hover:text-blue-600 transition">
                <a href="{{ $detailUrl }}">{{ $book['title'] }}</a>
            </h3>
            <p class="text-xs text-gray-500 mt-0.5">{{ $book['author'] }}</p>
            <p class="font-bold text-sm text-slate-900 mt-1.5">
                Rp {{ number_format($book['price'], 0, ',', '.') }}
            </p>
        </div>

        {{-- Tombol Keranjang / Stok Habis --}}
        <div class="pt-1">
            @if(($book['stock'] ?? 1) > 0)
                <form action="{{ route('cart.add', $book['id']) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="border border-gray-400 hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-800 text-xs font-medium px-3 py-1.5 transition">
                        + Keranjang
                    </button>
                </form>
            @else
                <button type="button" 
                        disabled 
                        class="border border-gray-200 bg-gray-50 text-gray-400 text-xs font-medium px-3 py-1.5 cursor-not-allowed">
                    Stok habis
                </button>
            @endif
        </div>
    </div>
</div>