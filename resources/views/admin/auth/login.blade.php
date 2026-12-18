<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Pustaka Ilmu</title>

    {{-- Google Fonts sesuai Bab 5.3.3 --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&family=Patrick+Hand&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#EEF0F3] text-[#1B2230] font-['IBM_Plex_Sans',sans-serif] flex items-center justify-center p-4 dark:bg-slate-900 dark:text-slate-100">

    <main class="w-full max-w-md bg-white border border-[#8F98A6] rounded-md shadow-sm p-6 sm:p-8 dark:bg-slate-800 dark:border-slate-700">
        {{-- Header --}}
        <header class="mb-6">
            <p class="font-['IBM_Plex_Mono',monospace] text-xs uppercase tracking-wider text-[#5F6B7C] dark:text-slate-400">
                Pustaka Ilmu
            </p>
            <h1 class="font-['Patrick_Hand',cursive] text-3xl text-[#1B2230] mt-1 dark:text-white">
                Login Admin
            </h1>
        </header>

        {{-- Notifikasi sukses (misal setelah logout) --}}
        @if (session('status'))
            <div role="status" class="mb-4 rounded border border-[#2F7D4F]/30 bg-[#DFF1E6] px-3 py-2 text-sm text-[#2F7D4F]">
                {{ session('status') }}
            </div>
        @endif

        {{-- Notifikasi peringatan (misal akses dashboard tanpa login) --}}
        @if (session('error'))
            <div role="alert" class="mb-4 rounded border border-[#9A5B00]/30 bg-[#FBEBC8] px-3 py-2 text-sm text-[#9A5B00]">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4" novalidate>
            @csrf

            {{-- Username --}}
            <div>
                <label for="username" class="block font-['IBM_Plex_Mono',monospace] text-xs uppercase tracking-wide text-[#5F6B7C] mb-1.5 dark:text-slate-300">
                    Username
                </label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    placeholder="admin"
                    autocomplete="username"
                    required
                    autofocus
                    class="w-full rounded border @error('username') border-red-600 @else border-[#8F98A6] @enderror bg-white px-3 py-2.5 text-sm text-[#1B2230] placeholder:text-[#5F6B7C]/70 focus:outline-none focus:ring-2 focus:ring-[#2F5BEA] focus:border-[#2F5BEA] dark:bg-slate-900 dark:text-white dark:border-slate-600"
                >
                @error('username')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Kata Sandi --}}
            <div>
                <label for="password" class="block font-['IBM_Plex_Mono',monospace] text-xs uppercase tracking-wide text-[#5F6B7C] mb-1.5 dark:text-slate-300">
                    Kata Sandi
                </label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                        class="w-full rounded border @error('password') border-red-600 @else border-[#8F98A6] @enderror bg-white px-3 py-2.5 pr-16 text-sm text-[#1B2230] placeholder:text-[#5F6B7C]/70 focus:outline-none focus:ring-2 focus:ring-[#2F5BEA] focus:border-[#2F5BEA] dark:bg-slate-900 dark:text-white dark:border-slate-600"
                    >
                    <button
                        type="button"
                        id="togglePassword"
                        aria-label="Tampilkan kata sandi"
                        class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-[#2F5BEA] hover:underline focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#2F5BEA] rounded-r"
                    >
                        Lihat
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600 dark:text-red-400" role="alert">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Ingat Saya --}}
            <div class="flex items-center">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    class="h-4 w-4 rounded border-[#8F98A6] text-[#2F5BEA] focus:ring-[#2F5BEA]"
                >
                <label for="remember" class="ml-2 text-sm text-[#5F6B7C] dark:text-slate-300">
                    Ingat sesi saya
                </label>
            </div>

            {{-- Tombol Masuk --}}
            <button
                type="submit"
                class="w-full rounded bg-[#2F5BEA] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#2449c7] focus:outline-none focus:ring-2 focus:ring-[#2F5BEA] focus:ring-offset-2 transition-colors motion-reduce:transition-none cursor-pointer"
            >
                Masuk
            </button>
        </form>
    </main>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        toggleBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleBtn.textContent = isPassword ? 'Sembunyi' : 'Lihat';
            toggleBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    </script>
</body>
</html>
