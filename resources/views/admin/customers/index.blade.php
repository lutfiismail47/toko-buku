@extends('layouts.admin')

@section('title', 'Kelola Pelanggan - Pustaka Ilmu')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-slate-900 mb-4">Kelola Pelanggan</h1>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Pelanggan --}}
    <div class="bg-white border border-gray-300 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100 border-b border-gray-300 text-[11px] font-semibold uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Kota</th>
                    <th class="px-4 py-3 text-center">Pesanan</th>
                    <th class="px-4 py-3">Total Belanja</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($customers as $customer)
                    @php
                        $latestOrder = $customer->orders->first();
                        $city = $latestOrder->city ?? '-';
                        $isActive = $customer->is_active ?? true;
                    @endphp
                    <tr class="hover:bg-gray-50 {{ $selectedCustomer && $selectedCustomer->id === $customer->id ? 'bg-slate-50' : '' }}">
                        <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">
                            {{ $customer->name }}
                        </td>
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                            {{ $customer->email }}
                        </td>
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                            {{ $city }}
                        </td>
                        <td class="px-4 py-3 text-center text-gray-700 whitespace-nowrap">
                            {{ $customer->orders_count }}
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">
                            Rp {{ number_format($customer->orders_sum_total ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if($isActive)
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                    Aktif
                                </span>
                            @else
                                <span class="bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.customers.index', ['detail' => $customer->id]) }}"
                                   class="px-3 py-1 text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white transition">
                                    Detail
                                </a>
                                <form action="{{ route('admin.customers.toggleStatus', $customer) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    @if($isActive)
                                        <button type="submit"
                                                class="px-3 py-1 text-xs font-semibold bg-rose-600 hover:bg-rose-700 text-white transition cursor-pointer">
                                            Nonaktifkan
                                        </button>
                                    @else
                                        <button type="submit"
                                                class="px-3 py-1 text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer">
                                            Aktifkan
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-sm text-gray-500">
                            Belum ada pelanggan yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Panel Detail Pelanggan (muncul saat klik Detail) --}}
    @if($selectedCustomer)
        @php
            $latestOrder = $selectedCustomer->orders->first();
            $statusBadges = [
                'pending' => ['label' => 'Diproses', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
                'paid' => ['label' => 'Dibayar', 'class' => 'bg-blue-50 text-blue-800 border-blue-200'],
                'shipped' => ['label' => 'Dikirim', 'class' => 'bg-indigo-50 text-indigo-800 border-indigo-200'],
                'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
                'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 text-rose-800 border-rose-200'],
            ];
        @endphp
        <div class="mt-5 bg-white border border-gray-300 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">{{ $selectedCustomer->name }}</h2>
                <a href="{{ route('admin.customers.index') }}"
                   class="text-xs font-semibold text-blue-600 hover:underline">
                    Tutup
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm mb-5 pb-4 border-b border-gray-200">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Email</p>
                    <p class="text-slate-800 mt-0.5">{{ $selectedCustomer->email }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Telepon</p>
                    <p class="text-slate-800 mt-0.5">{{ $selectedCustomer->phone ?? $latestOrder->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Kota</p>
                    <p class="text-slate-800 mt-0.5">{{ $latestOrder->city ?? '-' }}</p>
                </div>
            </div>

            <h3 class="text-sm font-bold text-slate-900 mb-3">Riwayat pesanan</h3>
            <div class="divide-y divide-gray-200">
                @forelse($selectedCustomer->orders as $order)
                    @php
                        $badge = $statusBadges[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'bg-gray-50 text-gray-700 border-gray-200'];
                    @endphp
                    <div class="py-2.5 flex flex-wrap items-center justify-between gap-2 text-sm">
                        <div class="text-slate-800">
                            <span class="font-semibold">{{ $order->order_number }}</span>
                            <span class="text-gray-400 mx-1.5">&bull;</span>
                            <span class="text-gray-600">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="border text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $badge['class'] }}">
                                {{ $badge['label'] }}
                            </span>
                            <span class="font-semibold text-slate-900 min-w-[90px] text-right">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 py-2">Pelanggan ini belum memiliki riwayat pesanan.</p>
                @endforelse
            </div>
        </div>
    @endif
</div>
@endsection