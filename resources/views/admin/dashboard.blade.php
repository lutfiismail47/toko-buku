@extends('layouts.admin')

@section('title', 'Dashboard Admin - Pustaka Ilmu')

@section('content')
<h2 class="text-2xl font-bold text-slate-900 mb-6">Dashboard</h2>

{{-- 4 Card Statistik --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white border border-gray-300 p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">JUMLAH BUKU</p>
        <p class="text-3xl font-bold text-slate-900">{{ $totalBooks }}</p>
    </div>
    <div class="bg-white border border-gray-300 p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">JUMLAH PESANAN</p>
        <p class="text-3xl font-bold text-slate-900">{{ $totalOrders }}</p>
    </div>
    <div class="bg-white border border-gray-300 p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">PENDAPATAN</p>
        <p class="text-3xl font-bold text-slate-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white border border-gray-300 p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">PERLU DIPROSES</p>
        <p class="text-3xl font-bold text-slate-900">{{ $pendingOrders }}</p>
    </div>
</div>

{{-- 2 Tabel --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Pesanan Terbaru --}}
    <div class="lg:col-span-7">
        <h3 class="text-base font-bold text-slate-900 mb-3">Pesanan terbaru</h3>
        <div class="bg-white border border-gray-300 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-200 text-xs uppercase text-gray-600 border-b border-gray-300">
                    <tr>
                        <th class="px-4 py-2.5">NO.</th>
                        <th class="px-4 py-2.5">PELANGGAN</th>
                        <th class="px-4 py-2.5 text-right">TOTAL</th>
                        <th class="px-4 py-2.5 text-center">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentOrders as $order)
                        @php
                            $statusClass = match(strtolower($order->status)) {
                                'completed', 'selesai', 'paid' => 'border-emerald-400 bg-emerald-50 text-emerald-700',
                                'processing', 'diproses', 'shipped', 'dikirim' => 'border-blue-400 bg-blue-50 text-blue-700',
                                'cancelled', 'batal' => 'border-red-400 bg-red-50 text-red-700',
                                default => 'border-amber-400 bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $order->order_number }}</td>
                            <td class="px-4 py-3">{{ $order->user->name ?? $order->recipient_name }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block px-2.5 py-0.5 text-xs border {{ $statusClass }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                Belum ada pesanan terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Stok Menipis --}}
    <div class="lg:col-span-5">
        <h3 class="text-base font-bold text-slate-900 mb-3">Stok menipis</h3>
        <div class="bg-white border border-gray-300 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-200 text-xs uppercase text-gray-600 border-b border-gray-300">
                    <tr>
                        <th class="px-4 py-2.5">BUKU</th>
                        <th class="px-4 py-2.5 text-right">STOK</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($lowStockBooks as $book)
                        <tr>
                            <td class="px-4 py-3">{{ $book->title }}</td>
                            <td class="px-4 py-3 text-right">
                                @if($book->stock <= 0)
                                    <span class="inline-block px-2.5 py-0.5 text-xs border border-slate-500 bg-slate-100 text-slate-700">
                                        Habis
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-0.5 text-xs border border-amber-400 bg-amber-50 text-amber-700">
                                        Sisa {{ $book->stock }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-4 py-6 text-center text-gray-500">
                                Semua stok buku aman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection