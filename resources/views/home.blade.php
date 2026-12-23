@extends('layouts.app')

@section('title', 'Beranda - Pustaka Ilmu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">

    {{-- 1. HERO BANNER PROMO (SLIDER 3 IKLAN) --}}
    <div class="relative">
        <div id="hero-carousel" class="relative overflow-hidden rounded-2xl shadow-lg group">
            <div id="carousel-track" class="flex transition-transform duration-500 ease-in-out">

                {{-- SLIDE 1: Asli dari kode lo --}}
                <div class="w-full flex-shrink-0 bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 text-white">
                    <div class="grid grid-cols-1 md:grid-cols-2 items-center p-8 md:p-12 gap-6">
                        <div class="space-y-4 z-10">
                            <span class="inline-block bg-white/20 backdrop-blur-sm text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full">
                                Pustaka Ilmu
                            </span>
                            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight">
                                DISKON 20%
                            </h1>
                            <p class="text-blue-100 text-sm md:text-base flex flex-wrap items-center gap-2">
                                <span class="font-medium text-white">Buku Fiksi</span>
                                <span>•</span>
                                <span>📅 Berlaku sampai <strong class="text-white">30 November</strong></span>
                            </p>
                            <div class="pt-2">
                                <a href="{{ route('catalog', ['category' => 'fiksi']) }}" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold px-6 py-3 rounded-xl shadow transition">
                                    🛒 Belanja Sekarang! &rsaquo;
                                </a>
                            </div>
                        </div>
                        <div class="hidden md:flex justify-end">
                            <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=600&q=80" 
                                 alt="Promo Buku Fiksi" 
                                 class="w-72 h-52 object-cover rounded-xl shadow-md rotate-2 border-4 border-white/20">
                        </div>
                    </div>
                </div>

                {{-- SLIDE 2: Promo Buku Teknologi --}}
                <div class="w-full flex-shrink-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-fuchsia-600 text-white">
                    <div class="grid grid-cols-1 md:grid-cols-2 items-center p-8 md:p-12 gap-6">
                        <div class="space-y-4 z-10">
                            <span class="inline-block bg-white/20 backdrop-blur-sm text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full">
                                Promo Spesial
                            </span>
                            <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight">
                                CASHBACK 15%
                            </h2>
                            <p class="text-indigo-100 text-sm md:text-base flex flex-wrap items-center gap-2">
                                <span class="font-medium text-white">Buku Teknologi</span>
                                <span>•</span>
                                <span>💻 Koleksi Coding &amp; IT Pilihan</span>
                            </p>
                            <div class="pt-2">
                                <a href="{{ route('catalog', ['category' => 'teknologi']) }}" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold px-6 py-3 rounded-xl shadow transition">
                                    🛒 Lihat Koleksi &rsaquo;
                                </a>
                            </div>
                        </div>
                        <div class="hidden md:flex justify-end">
                            <img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=600&q=80" 
                                 alt="Promo Buku Teknologi" 
                                 class="w-72 h-52 object-cover rounded-xl shadow-md -rotate-2 border-4 border-white/20">
                        </div>
                    </div>
                </div>

                {{-- SLIDE 3: Gratis Ongkir / Buku Terbaru --}}
                <div class="w-full flex-shrink-0 bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 text-white">
                    <div class="grid grid-cols-1 md:grid-cols-2 items-center p-8 md:p-12 gap-6">
                        <div class="space-y-4 z-10">
                            <span class="inline-block bg-white/20 backdrop-blur-sm text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full">
                                Gratis Ongkir
                            </span>
                            <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight">
                                BUKU TERBARU
                            </h2>
                            <p class="text-emerald-100 text-sm md:text-base flex flex-wrap items-center gap-2">
                                <span class="font-medium text-white">Semua Kategori</span>
                                <span>•</span>
                                <span>🚚 Minimal belanja Rp100.000</span>
                            </p>
                            <div class="pt-2">
                                <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-emerald-700 font-bold px-6 py-3 rounded-xl shadow transition">
                                    🛒 Jelajahi Katalog &rsaquo;
                                </a>
                            </div>
                        </div>
                        <div class="hidden md:flex justify-end">
                            <img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=600&q=80" 
                                 alt="Buku Terbaru" 
                                 class="w-72 h-52 object-cover rounded-xl shadow-md rotate-2 border-4 border-white/20">
                        </div>
                    </div>
                </div>

            </div>

            {{-- Tombol Geser Kiri --}}
            <button id="prev-slide" type="button" aria-label="Slide sebelumnya"
                class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/80 hover:bg-white text-slate-800 shadow flex items-center justify-center opacity-0 group-hover:opacity-100 transition z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            {{-- Tombol Geser Kanan --}}
            <button id="next-slide" type="button" aria-label="Slide berikutnya"
                class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/80 hover:bg-white text-slate-800 shadow flex items-center justify-center opacity-0 group-hover:opacity-100 transition z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        {{-- Indikator 3 Dots (di bawah banner) --}}
        <div id="carousel-dots" class="flex items-center justify-center gap-2 mt-3">
            <button type="button" data-slide="0" aria-label="Slide 1"
                class="w-2.5 h-2.5 rounded-full bg-slate-900 border border-slate-900 transition-all"></button>
            <button type="button" data-slide="1" aria-label="Slide 2"
                class="w-2.5 h-2.5 rounded-full bg-transparent border border-slate-700 hover:bg-slate-400 transition-all"></button>
            <button type="button" data-slide="2" aria-label="Slide 3"
                class="w-2.5 h-2.5 rounded-full bg-transparent border border-slate-700 hover:bg-slate-400 transition-all"></button>
        </div>
    </div>

    {{-- 2. KATEGORI --}}
    <section class="space-y-4">
        <h2 class="text-xl font-bold text-slate-800">Kategori</h2>
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $cat)
                <a href="{{ route('catalog', ['category' => $cat->slug]) }}" 
                   class="flex items-center gap-2 bg-white hover:bg-blue-50 border border-slate-200 hover:border-blue-300 text-slate-700 hover:text-blue-600 px-4 py-2.5 rounded-xl text-sm font-medium shadow-sm transition">
                    <span>{{ $cat->icon }}</span>
                    <span>{{ $cat->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 3. BUKU TERBARU --}}
    <section id="katalog" class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-800">Buku Terbaru</h2>
            <a href="{{ route('catalog') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat semua &rsaquo;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($latestBooks as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>
    </section>

    {{-- 4. BUKU TERLARIS (BEST SELLERS) --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-800">Buku Terlaris</h2>
            <a href="{{ route('catalog') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat semua &rsaquo;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($bestSellers as $index => $book)
                <x-book-card :book="$book" :rank="$index + 1" />
            @endforeach
        </div>
    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const track = document.getElementById('carousel-track');
        const carousel = document.getElementById('hero-carousel');
        const dots = document.querySelectorAll('#carousel-dots button');
        const prevBtn = document.getElementById('prev-slide');
        const nextBtn = document.getElementById('next-slide');

        const totalSlides = dots.length;
        let currentIndex = 0;
        let autoSlideTimer;

        function updateCarousel(index) {
            currentIndex = (index + totalSlides) % totalSlides;
            track.style.transform = `translateX(-${currentIndex * 100}%)`;

            dots.forEach((dot, i) => {
                if (i === currentIndex) {
                    dot.classList.add('bg-slate-900', 'border-slate-900');
                    dot.classList.remove('bg-transparent', 'border-slate-700');
                } else {
                    dot.classList.remove('bg-slate-900', 'border-slate-900');
                    dot.classList.add('bg-transparent', 'border-slate-700');
                }
            });
        }

        function startAutoSlide() {
            autoSlideTimer = setInterval(() => {
                updateCarousel(currentIndex + 1);
            }, 4500);
        }

        function resetAutoSlide() {
            clearInterval(autoSlideTimer);
            startAutoSlide();
        }

        prevBtn.addEventListener('click', () => {
            updateCarousel(currentIndex - 1);
            resetAutoSlide();
        });

        nextBtn.addEventListener('click', () => {
            updateCarousel(currentIndex + 1);
            resetAutoSlide();
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                updateCarousel(Number(dot.dataset.slide));
                resetAutoSlide();
            });
        });

        carousel.addEventListener('mouseenter', () => clearInterval(autoSlideTimer));
        carousel.addEventListener('mouseleave', startAutoSlide);

        startAutoSlide();
    });
</script>
@endsection