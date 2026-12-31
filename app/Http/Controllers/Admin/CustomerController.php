<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', '!=', 'admin')
            ->withCount('orders')
            ->withSum('orders', 'total')
            ->with(['orders' => fn ($q) => $q->latest()])
            ->latest()
            ->get();

        $selectedCustomer = null;
        if ($request->has('detail')) {
            $selectedCustomer = $customers->firstWhere('id', (int) $request->query('detail'));
        }

        return view('admin.customers.index', compact('customers', 'selectedCustomer'));
    }

    public function toggleStatus(User $customer)
    {
        $customer->update([
            'is_active' => !$customer->is_active,
        ]);

        $statusText = $customer->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun pelanggan {$customer->name} berhasil {$statusText}.");
    }
}