@extends('layouts.admin')

@section('title', 'Tambah Kategori - Pustaka Ilmu')

@section('content')
<div class="bg-white border border-gray-300 p-6 max-w-xl">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Tambah Kategori</h2>
        <a href="{{ route('admin.categories.index') }}"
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

    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                   placeholder="Contoh: Fiksi, Teknologi, Bisnis"
                   class="w-full px-3 py-2 border border-gray-300 text-sm focus:outline-none focus:border-slate-900">
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition">
                Simpan Kategori
            </button>
            <a href="{{ route('admin.categories.index') }}"
               class="px-4 py-2 border border-gray-300 text-sm text-gray-700 hover:bg-gray-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection