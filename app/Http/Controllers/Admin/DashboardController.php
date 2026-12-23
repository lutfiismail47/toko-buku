<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $lowStockBooks = Book::where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // Placeholder sementara sampai tabel orders dibuat
        $totalOrders = 0;
        $totalRevenue = 0;
        $pendingOrders = 0;
        $recentOrders = collect();

        return view('admin.dashboard', compact(
            'totalBooks',
            'lowStockBooks',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'recentOrders'
        ));
    }
}