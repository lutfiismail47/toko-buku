@extends('layouts.app')

@section('title', 'Checkout - Pustaka Ilmu')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Checkout</h1>

    @if(session('error'))
        <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST" class="flex flex-col lg:flex-row gap-6 items-start">
        @csrf

        {{-- KOLOM KIRI --}}
        <div class="flex-1 w-full space-y-5">

            {{-- 1. Data Penerima --}}
            <div class="bg-white border border-gray-300 p-6">
                <h2 class="text-base font-bold text-slate-900 mb-4">Data penerima</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="recipient_name" class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 mb-1.5">
                            NAMA LENGKAP
                        </label>
                        <input type="text"
                               id="recipient_name"
                               name="recipient_name"
                               value="{{ old('recipient_name', $user->name) }}"
                               required
                               class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('recipient_name') border-rose-500 @enderror">
                        @error('recipient_name')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 mb-1.5">
                            NO. TELEPON
                        </label>
                        <input type="text"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $user->phone ?? '') }}"
                               placeholder="0812-1111-2222"
                               required
                               class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('phone') border-rose-500 @enderror">
                        @error('phone')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="address" class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 mb-1.5">
                        ALAMAT LENGKAP
                    </label>
                    <textarea id="address"
                              name="address"
                              rows="3"
                              placeholder="Jl. Contoh No. 10, RT 001/RW 002, Kel. ..., Kec. ..."
                              required
                              class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('address') border-rose-500 @enderror">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 mb-1.5">
                            KOTA
                        </label>
                        <input type="text"
                               id="city"
                               name="city"
                               value="{{ old('city') }}"
                               placeholder="Bandung"
                               required
                               class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('city') border-rose-500 @enderror">
                        @error('city')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="postal_code" class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 mb-1.5">
                            KODE POS
                        </label>
                        <input type="text"
                               id="postal_code"
                               name="postal_code"
                               value="{{ old('postal_code') }}"
                               placeholder="40111"
                               required
                               class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-800 focus:outline-none focus:border-gray-500 @error('postal_code') border-rose-500 @enderror">
                        @error('postal_code')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- 2. Pengiriman --}}
            <div class="bg-white border border-gray-300 p-6">
                <h2 class="text-base font-bold text-slate-900 mb-4">Pengiriman</h2>
                <label for="courier" class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 mb-1.5">
                    KURIR
                </label>
                <select id="courier"
                        name="courier"
                        class="w-full border border-gray-300 px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:border-gray-500">
                    @foreach($couriers as $key => $info)
                        <option value="{{ $key }}" data-cost="{{ $info['cost'] }}" {{ old('courier', 'JNE') === $key ? 'selected' : '' }}>
                            {{ $info['label'] }}
                        </option>
                    @endforeach
                </select>
                @error('courier')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 3. Pembayaran --}}
            <div class="bg-white border border-gray-300 p-6">
                <h2 class="text-base font-bold text-slate-900 mb-4">Pembayaran</h2>
                <div class="space-y-2.5">
                    @foreach(['Transfer bank', 'Bayar di tempat (COD)', 'E-wallet'] as $method)
                        <label class="flex items-center gap-3 border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 cursor-pointer hover:bg-gray-50">
                            <input type="radio"
                                   name="payment_method"
                                   value="{{ $method }}"
                                   {{ old('payment_method', 'Transfer bank') === $method ? 'checked' : '' }}
                                   class="accent-slate-900">
                            <span>{{ $method }}</span>
                        </label>
                    @endforeach
                </div>
                @error('payment_method')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- KOLOM KANAN: Ringkasan Pesanan --}}
        <div class="w-full lg:w-[360px] shrink-0 bg-white border border-gray-300 p-6 lg:sticky lg:top-24">
            <h2 class="text-base font-bold text-slate-900 mb-4">Pesanan Anda</h2>

            <div class="space-y-2.5 text-sm text-gray-700 pb-4 border-b border-gray-200">
                @foreach($items as $item)
                    <div class="flex justify-between gap-3">
                        <span class="truncate">{{ $item['book']->title }} &times; {{ $item['qty'] }}</span>
                        <span class="shrink-0 text-slate-800">Rp {{ number_format($item['line_total'], 0, ',', '.') }}</span>
                    </div>
                @endforeach

                <div class="flex justify-between gap-3 text-gray-500 pt-1">
                    <span>Ongkir</span>
                    <span id="shipping-cost-text">Rp 15.000</span>
                </div>
            </div>

            <div class="flex justify-between items-center py-4 text-base font-bold text-slate-900">
                <span>Total</span>
                <span id="total-cost-text">Rp {{ number_format($subtotal + 15000, 0, ',', '.') }}</span>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 text-sm transition cursor-pointer">
                Buat pesanan
            </button>

            <a href="{{ route('cart.index') }}"
               class="block w-full text-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-2.5 text-sm mt-2.5 transition">
                Kembali ke keranjang
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const subtotal = {{ $subtotal }};
    const courierSelect = document.getElementById('courier');
    const shippingText = document.getElementById('shipping-cost-text');
    const totalText = document.getElementById('total-cost-text');

    function formatRupiah(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function updateSummary() {
        const selected = courierSelect.options[courierSelect.selectedIndex];
        const cost = parseInt(selected.dataset.cost || '0', 10);
        shippingText.textContent = formatRupiah(cost);
        totalText.textContent = formatRupiah(subtotal + cost);
    }

    courierSelect.addEventListener('change', updateSummary);
    updateSummary();
});
</script>
@endsection