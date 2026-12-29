@extends('layouts.app')

@section('title', 'Pesanan Saya - Pustaka Ilmu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Pesanan saya</h1>

    @if(session('success'))
        <div class="mb-5 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->count() > 0)
        <div class="space-y-4">
            @foreach($orders as $order)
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

                <div class="bg-white border border-gray-300 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-gray-200">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">No. Pesanan</p>
                            <p class="text-sm font-bold text-slate-900">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 text-xs font-semibold border {{ $statusInfo['class'] }}">
                                {{ $statusInfo['label'] }}
                            </span>
                            <a href="{{ route('orders.show', $order) }}"
                               class="border border-gray-300 hover:bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 transition">
                                Lihat detail
                            </a>
                        </div>
                    </div>

                    <div class="pt-4 space-y-2 text-sm text-gray-700">
                        @foreach($order->items->take(3) as $item)
                            <div class="flex justify-between gap-4">
                                <span class="truncate">{{ $item->book->title ?? 'Buku tidak tersedia' }} &times; {{ $item->qty }}</span>
                                <span class="shrink-0 text-slate-800">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                            </div>
                        @endforeach

                        @if($order->items->count() > 3)
                            <p class="text-xs text-gray-400">+ {{ $order->items->count() - 3 }} buku lainnya</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-4 mt-4 border-t border-gray-200 text-sm">
                        <span class="text-gray-500">{{ $order->courier }} &middot; {{ $order->payment_method }}</span>
                        <div>
                            <span class="text-gray-500 mr-2">Total:</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white border border-gray-300 p-12 text-center">
            <p class="text-sm text-gray-500 mb-4">Kamu belum punya riwayat pesanan.</p>
            <a href="{{ route('catalog') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 text-sm transition">
                Mulai belanja
            </a>
        </div>
    @endif
</div>
@endsection