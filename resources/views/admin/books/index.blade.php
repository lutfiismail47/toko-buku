@extends('layouts.admin')

@section('title', 'Kelola Buku - Pustaka Ilmu')

@section('content')
<div class="bg-white border border-gray-300 p-6">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-4 mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Kelola Buku</h2>
        <a href="{{ route('admin.books.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition shrink-0">
            + Tambah buku
        </a>
    </div>

    {{-- Alert Sukses --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-300 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search Bar (Live Search) --}}
    <form action="{{ route('admin.books.index') }}" method="GET" data-live-search class="mb-6 flex gap-2 max-w-md">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari judul atau penulis"
               class="w-full px-3 py-2 border border-gray-300 text-sm focus:outline-none focus:border-slate-900">
        @if (request('search'))
            <a href="{{ route('admin.books.index') }}"
               class="px-3 py-2 border border-gray-300 text-sm text-gray-600 hover:bg-gray-100">
                Reset
            </a>
        @endif
    </form>

    {{-- Area yang di-update otomatis oleh Live Search --}}
    <div id="live-search-results">
        {{-- Tabel Buku --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-300 text-xs uppercase text-gray-500">
                        <th class="py-3 pr-4 font-semibold">Judul</th>
                        <th class="py-3 px-4 font-semibold">Penulis</th>
                        <th class="py-3 px-4 font-semibold">Kategori</th>
                        <th class="py-3 px-4 font-semibold">Harga</th>
                        <th class="py-3 px-4 font-semibold">Stok</th>
                        <th class="py-3 pl-4 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($books as $book)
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
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 pr-4">
                                <div class="flex items-center gap-3">
                                    @if ($coverUrl)
                                        <img src="{{ $coverUrl }}"
                                             alt="{{ $book->title }}"
                                             style="width: 40px; height: 56px; object-fit: cover; flex-shrink: 0;"
                                             class="border border-gray-200 rounded-sm">
                                    @else
                                        <div class="w-10 h-14 bg-gray-100 border border-gray-200 flex items-center justify-center text-[10px] text-gray-400 shrink-0 rounded-sm">
                                            No img
                                        </div>
                                    @endif
                                    <span class="font-semibold text-slate-900">{{ $book->title }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-gray-700">{{ $book->author }}</td>
                            <td class="py-3 px-4 text-gray-700">{{ $book->category->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($book->price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="{{ $book->stock <= 5 ? 'text-red-600 font-semibold' : 'text-gray-700' }}">
                                    {{ $book->stock }}
                                </span>
                            </td>
                            <td class="py-3 pl-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.books.edit', $book) }}"
                                       class="px-3 py-1 border border-gray-300 text-xs font-medium text-slate-700 hover:bg-gray-100 transition">
                                        Ubah
                                    </a>
                                    <form action="{{ route('admin.books.destroy', $book) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin mau hapus buku {{ $book->title }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 border border-amber-300 text-xs font-medium text-amber-700 hover:bg-amber-50 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-500">
                                Belum ada data buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($books->hasPages())
            <div class="mt-6">
                {{ $books->links() }}
            </div>
        @endif
    </div>
</div>
@endsection