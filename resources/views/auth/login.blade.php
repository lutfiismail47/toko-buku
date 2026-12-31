@extends('layouts.app')

@section('title', 'Masuk - Pustaka Ilmu')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white border border-gray-300 p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Masuk</h1>

        @if(session('error'))
            <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                    EMAIL
                </label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       placeholder="sari@contoh.id"
                       required
                       autofocus
                       class="w-full border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('email') border-rose-500 @enderror">
                @error('email')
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
                       placeholder="••••••••••"
                       required
                       class="w-full border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('password') border-rose-500 @enderror">
                @error('password')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Masuk --}}
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 text-sm transition">
                Masuk
            </button>
        </form>

        <p class="text-sm text-gray-600 mt-5">
            Belum punya akun?
            <a href="{{ Route::has('register') ? route('register') : '#' }}" class="text-blue-600 underline hover:text-blue-700">
                Daftar
            </a>
        </p>
    </div>
</div>
@endsection