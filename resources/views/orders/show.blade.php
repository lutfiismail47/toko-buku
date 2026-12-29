@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number . ' - Pustaka Ilmu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs text-gray-500 hover:text-slate-900">&larr; Kembali ke Pesanan saya</a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Detail Pesanan</h1>
            <p class="text-sm text-gray-500">{{ $order->order_number }} &middot; {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>

        @php
            $statusMap = [
                'pending' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                'paid' => ['label' => 'Dibayar', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                'shipped' => ['label' => 'Dikirim', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
                'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
            ];
            $statusInfo = $statusMap[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'bg-gray-50 text-gray-700 border-gray-200'];
        @endphp
        <span class="px-3 py-1.5 text-xs font-semibold border {{ $statusInfo['class'] }}">
            {{ $statusInfo['label'] }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        {{-- Kiri: Rincian Buku --}}
        <div class="lg:col-span-2 bg-white border border-gray-300 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Daftar buku</h2>
            <div class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <div class="py-3 flex items-center justify-between gap-4 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900 truncate">{{ $item->book->title ?? 'Buku tidak tersedia' }}</p>
                            <p class="text-xs text-gray-500">{{ $item->qty }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-semibold text-slate-900 shrink-0">
                            Rp {{ number_format($item->line_total, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 pt-4 border-t border-gray-200 space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Ongkir ({{ $order->courier }})</span>
                    <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-base font-bold text-slate-900 pt-2 border-t border-gray-200">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Kanan: Info Pengiriman & Pembayaran --}}
        <div class="bg-white border border-gray-300 p-6 space-y-5 text-sm">
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">Alamat pengiriman</h2>
                <p class="font-semibold text-slate-900">{{ $order->recipient_name }}</p>
                <p class="text-gray-600">{{ $order->phone }}</p>
                <p class="text-gray-600 mt-1">{{ $order->address }}</p>
                <p class="text-gray-600">{{ $order->city }}, {{ $order->postal_code }}</p>
            </div>

            <div class="pt-4 border-t border-gray-200">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Kurir</h2>
                <p class="text-slate-900 font-medium">{{ $order->courier }}</p>
            </div>

            <div class="pt-4 border-t border-gray-200">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Metode pembayaran</h2>
                <p class="text-slate-900 font-medium">{{ $order->payment_method }}</p>
            </div>
        </div>
    </div>
</div>
@endsection