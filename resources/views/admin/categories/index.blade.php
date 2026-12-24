@extends('layouts.admin')

@section('title', 'Kelola Kategori - Pustaka Ilmu')

@section('content')
<div class="bg-white border border-gray-300 p-6">
    <h2 class="text-2xl font-bold text-slate-900 mb-4">Kelola Kategori</h2>

    {{-- Alert Sukses / Error --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-300 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-300 text-red-800 text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form Tambah Kategori Baru (Inline sesuai Figma) --}}
    <form action="{{ route('admin.categories.store') }}" method="POST" class="mb-5">
        @csrf
        <div class="flex flex-wrap items-center gap-2">
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Nama kategori baru"
                   required
                   class="w-full sm:w-72 border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-gray-500">
            <button type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition shrink-0">
                + Tambah
            </button>
        </div>
        @error('name')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </form>

    {{-- Tabel Kategori --}}
    <div class="overflow-x-auto border border-gray-300">
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-gray-300 text-xs uppercase text-gray-600">
                    <th class="py-2.5 px-4 font-semibold">Nama Kategori</th>
                    <th class="py-2.5 px-4 font-semibold text-right">Jumlah Buku</th>
                    <th class="py-2.5 px-4 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($categories as $category)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-4 font-medium text-slate-900">{{ $category->name }}</td>
                        <td class="py-2.5 px-4 text-right text-gray-700 tabular-nums">{{ $category->books_count }}</td>
                        <td class="py-2.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="px-3 py-1 border border-gray-400 text-xs font-medium text-slate-800 hover:bg-gray-100 transition">
                                    Ubah
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin mau hapus kategori {{ $category->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 border border-amber-600/60 text-xs font-medium text-amber-800 hover:bg-amber-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center text-gray-500">
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Catatan Kaki --}}
    <p class="mt-3 text-xs font-mono text-gray-500">
        Kategori yang masih dipakai buku tidak bisa dihapus.
    </p>

    @if ($categories->hasPages())
        <div class="mt-6">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection