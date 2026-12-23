@extends('layouts.app')

@section('title', 'Daftar Akun - Pustaka Ilmu')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white border border-gray-300 p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Daftar akun</h1>

        <form action="{{ route('register.post') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                    NAMA LENGKAP
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       required
                       autofocus
                       class="w-full border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('name') border-rose-500 @enderror">
                @error('name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                    EMAIL
                </label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       required
                       class="w-full border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('email') border-rose-500 @enderror">
                @error('email')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- No. Telepon --}}
            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                    NO. TELEPON
                </label>
                <input type="text"
                       name="phone"
                       id="phone"
                       value="{{ old('phone') }}"
                       class="w-full border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('phone') border-rose-500 @enderror">
                @error('phone')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kata Sandi --}}
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                    KATA SANDI
                </label>
                <input type="password"
                       name="password"
                       id="password"
                       required
                       class="w-full border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('password') border-rose-500 @enderror">
                @error('password')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Buat Akun --}}
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 text-sm transition">
                Buat akun
            </button>
        </form>

        <p class="text-sm text-gray-600 mt-5">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 underline hover:text-blue-700">
                Masuk
            </a>
        </p>
    </div>
</div>
@endsection