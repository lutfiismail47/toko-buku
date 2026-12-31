@extends('layouts.app')

@section('title', 'Kontak & Tentang - Pustaka Ilmu')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Kolom Kiri: Tentang Pustaka Ilmu --}}
        <div class="lg:col-span-7">
            <h1 class="text-3xl font-bold text-slate-900 mb-5">Tentang Pustaka Ilmu</h1>

            {{-- Foto Toko Buku --}}
            <div class="mb-5 overflow-hidden border border-gray-300 bg-gray-100">
                <img
                    src="{{ asset('images/toko-buku.jpg') }}"
                    alt="Interior Toko Buku Pustaka Ilmu"
                    class="w-full h-64 object-cover"
                    onerror="this.src='https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1000&q=80'"
                >
            </div>

            {{-- Deskripsi --}}
            <p class="text-slate-700 leading-relaxed mb-6">
                Pustaka Ilmu adalah toko buku independen yang menjual buku fiksi, anak, teknologi, kuliner, sejarah,
                dan bisnis. Pesanan dikemas dalam 1&times;24 jam dan dikirim lewat kurir pilihan Anda.
            </p>

            {{-- Box Info Kontak --}}
            <div class="bg-white border border-gray-300 p-5">
                <dl class="space-y-3 text-sm">
                    <div class="flex flex-col sm:flex-row sm:gap-6">
                        <dt class="w-28 text-xs font-semibold uppercase tracking-wider text-gray-500 pt-0.5">ALAMAT</dt>
                        <dd class="text-slate-900">Jl. Pustaka No. 12, Bandung</dd>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:gap-6">
                        <dt class="w-28 text-xs font-semibold uppercase tracking-wider text-gray-500 pt-0.5">JAM BUKA</dt>
                        <dd class="text-slate-900">Senin&ndash;Sabtu, 09.00&ndash;18.00</dd>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:gap-6">
                        <dt class="w-28 text-xs font-semibold uppercase tracking-wider text-gray-500 pt-0.5">TELEPON</dt>
                        <dd class="text-slate-900">022-1234-5678</dd>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:gap-6">
                        <dt class="w-28 text-xs font-semibold uppercase tracking-wider text-gray-500 pt-0.5">EMAIL</dt>
                        <dd class="text-slate-900">halo@pustakailmu.example</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Kolom Kanan: Form Kirim Pesan --}}
        <div class="lg:col-span-5">
            <div class="bg-white border border-gray-300 p-6">
                <h2 class="text-xl font-bold text-slate-900 mb-5">Kirim pesan</h2>

                @if(session('success'))
                    <div class="mb-4 p-3 text-sm border border-emerald-400 bg-emerald-50 text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">
                            NAMA
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', auth()->user()->name ?? '') }}"
                            required
                            class="w-full px-3 py-2 border border-gray-400 text-sm focus:outline-none focus:border-blue-600"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">
                            EMAIL
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email ?? '') }}"
                            required
                            class="w-full px-3 py-2 border border-gray-400 text-sm focus:outline-none focus:border-blue-600"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1.5">
                            PESAN
                        </label>
                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            required
                            class="w-full px-3 py-2 border border-gray-400 text-sm focus:outline-none focus:border-blue-600"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition-colors"
                    >
                        Kirim
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection