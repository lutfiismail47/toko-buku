<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $query = Order::with(['user', 'items.book'])->latest();

        if ($statusFilter && in_array($statusFilter, ['pending', 'paid', 'shipped', 'completed', 'cancelled'])) {
            if ($statusFilter === 'pending') {
                $query->whereIn('status', ['pending', 'paid']);
            } else {
                $query->where('status', $statusFilter);
            }
        }

        $orders = $query->get();

        $counts = [
            'all' => Order::count(),
            'processing' => Order::whereIn('status', ['pending', 'paid'])->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => Order::where('status', 'completed')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts', 'statusFilter'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,shipped,completed,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pesanan ' . $order->order_number . ' berhasil diperbarui.');
    }
}