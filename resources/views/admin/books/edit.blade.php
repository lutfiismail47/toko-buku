@extends('layouts.admin')

@section('title', 'Ubah Buku - Pustaka Ilmu')

@section('content')
<div class="bg-white border border-gray-300 p-6 max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Ubah Buku</h2>
        <a href="{{ route('admin.books.index') }}"
           class="px-3 py-1.5 border border-gray-300 text-sm text-gray-700 hover:bg-gray-100 transition">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-300 text-red-800 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
            <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required
                   class="w-full px-3 py-2 border border-gray-300 text-sm focus:outline-none focus:border-slate-900">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="author" class="block text-sm font-medium text-slate-700 mb-1">Penulis</label>
                <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" required
                       class="w-full px-3 py-2 border border-gray-300 text-sm focus:outline-none focus:border-slate-900">
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                <select id="category_id" name="category_id" required
                        class="w-full px-3 py-2 border border-gray-300 text-sm bg-white focus:outline-none focus:border-slate-900">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="price" class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                <input type="number" id="price" name="price" value="{{ old('price', $book->price) }}" min="0" required
                       class="w-full px-3 py-2 border border-gray-300 text-sm focus:outline-none focus:border-slate-900">
            </div>

            <div>
                <label for="stock" class="block text-sm font-medium text-slate-700 mb-1">Stok</label>
                <input type="number" id="stock" name="stock" value="{{ old('stock', $book->stock) }}" min="0" required
                       class="w-full px-3 py-2 border border-gray-300 text-sm focus:outline-none focus:border-slate-900">
            </div>
        </div>

        <div>
            <label for="cover" class="block text-sm font-medium text-slate-700 mb-1">Ganti Cover Buku (Opsional)</label>
            @if ($book->cover)
                <div class="mb-2">
                    <img src="{{ \Illuminate\Support\Str::startsWith($book->cover, ['http://', 'https://']) ? $book->cover : (file_exists(public_path($book->cover)) ? asset($book->cover) : asset('storage/' . $book->cover)) }}"
                         alt="{{ $book->title }}"
                         style="width: 64px; height: 88px; object-fit: cover;"
                         class="border border-gray-200 rounded-sm">
                </div>
            @endif
            <input type="file" id="cover" name="cover" accept="image/*"
                   class="w-full px-3 py-2 border border-gray-300 text-sm bg-white">
            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti cover.</p>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full px-3 py-2 border border-gray-300 text-sm focus:outline-none focus:border-slate-900">{{ old('description', $book->description) }}</textarea>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.books.index') }}"
               class="px-4 py-2 border border-gray-300 text-sm text-gray-700 hover:bg-gray-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection