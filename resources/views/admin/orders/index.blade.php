@extends('layouts.admin')

@section('title', 'Kelola Pesanan - Pustaka Ilmu')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-slate-900 mb-4">Kelola Pesanan</h1>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tab Filter Status --}}
    <div class="flex flex-wrap items-center gap-2 mb-5">
        <a href="{{ route('admin.orders.index') }}"
           class="px-3.5 py-1.5 text-xs font-semibold border transition {{ !$statusFilter ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
           class="px-3.5 py-1.5 text-xs font-semibold border transition {{ $statusFilter === 'pending' ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
            Diproses ({{ $counts['processing'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}"
           class="px-3.5 py-1.5 text-xs font-semibold border transition {{ $statusFilter === 'shipped' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
            Dikirim ({{ $counts['shipped'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}"
           class="px-3.5 py-1.5 text-xs font-semibold border transition {{ $statusFilter === 'completed' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
            Selesai ({{ $counts['completed'] }})
        </a>
    </div>

    {{-- Tabel Pesanan --}}
    <div class="bg-white border border-gray-300 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100 border-b border-gray-300 text-[11px] font-semibold uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-4 py-3">No.</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Isi Pesanan</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($orders as $order)
                    @php
                        $selectColors = [
                            'pending' => 'bg-amber-50 text-amber-800 border-amber-300',
                            'paid' => 'bg-blue-50 text-blue-800 border-blue-300',
                            'shipped' => 'bg-indigo-50 text-indigo-800 border-indigo-300',
                            'completed' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
                            'cancelled' => 'bg-rose-50 text-rose-800 border-rose-300',
                        ];
                        $colorClass = $selectColors[$order->status] ?? 'bg-gray-50 text-gray-800 border-gray-300';
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">
                            {{ $order->order_number }}
                        </td>
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                            {{ $order->created_at->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-slate-800 whitespace-nowrap">
                            {{ $order->recipient_name }}
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            <ul class="space-y-0.5 text-xs">
                                @foreach($order->items as $item)
                                    <li>{{ $item->book->title ?? 'Buku dihapus' }} &times;{{ $item->qty }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status"
                                        onchange="this.form.submit()"
                                        class="border px-2.5 py-1 text-xs font-semibold cursor-pointer focus:outline-none {{ $colorClass }}">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Diproses (Menunggu)</option>
                                    <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Dibayar</option>
                                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Dikirim</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-sm text-gray-500">
                            Belum ada pesanan di kategori ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection