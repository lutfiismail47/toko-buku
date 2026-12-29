<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private array $couriers = [
        'JNE' => ['label' => 'JNE · Rp 15.000', 'cost' => 15000],
        'J&T' => ['label' => 'J&T · Rp 18.000', 'cost' => 18000],
        'SiCepat' => ['label' => 'SiCepat · Rp 12.000', 'cost' => 12000],
    ];

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Fitur ini hanya bisa diakses setelah login.');
        }

        $cartItems = CartItem::with('book')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kamu masih kosong.');
        }

        $items = [];$subtotal = 0;

        foreach ($cartItems as$cartItem) {
            $book =$cartItem->book;
            if (!$book || $book->stock <= 0) {$cartItem->delete();
                continue;
            }

            $qty = min($cartItem->qty,$book->stock);
            if ($qty !==$cartItem->qty) {
                $cartItem->update(['qty' =>$qty]);
            }

            $lineTotal = $book->price * $qty;
            $subtotal +=$lineTotal;

            $items[] = [
                'book' => $book,
                'qty' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Semua buku di keranjang sedang habis stoknya.');
        }

        $couriers =$this->couriers;
        $user = auth()->user();

        return view('checkout.index', compact('items', 'subtotal', 'couriers', 'user'));
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Fitur ini hanya bisa diakses setelah login.');
        }

        $validated =$request->validate([
            'recipient_name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'courier' => 'required|in:JNE,J&T,SiCepat',
            'payment_method' => 'required|in:Transfer bank,Bayar di tempat (COD),E-wallet',
        ]);

        $cartItems = CartItem::with('book')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kamu masih kosong.');
        }

        $shippingCost = $this->couriers[$validated['courier']]['cost'];

        $order = DB::transaction(function () use ($cartItems,$validated, $shippingCost) {$subtotal = 0;
            $orderItemsData = [];

            foreach ($cartItems as$cartItem) {
                $book =$cartItem->book;
                if (!$book || $book->stock <$cartItem->qty) {
                    abort(back()->with('error', 'Stok buku "' . ($book->title ?? '-') . '" tidak mencukupi.'));
                }

                $lineTotal = $book->price * $cartItem->qty;
                $subtotal +=$lineTotal;

                $orderItemsData[] = [
                    'book_id' => $book->id,
                    'qty' => $cartItem->qty,
                    'price' => $book->price,
                    'line_total' => $lineTotal,
                ];

                $book->decrement('stock',$cartItem->qty);
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'PI-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'recipient_name' => $validated['recipient_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'],
                'courier' => $validated['courier'],
                'shipping_cost' => $shippingCost,
                'payment_method' => $validated['payment_method'],
                'subtotal' => $subtotal,
                'total' => $subtotal +$shippingCost,
                'status' => 'pending',
            ]);

            foreach ($orderItemsData as$itemData) {
                $itemData['order_id'] =$order->id;
                OrderItem::create($itemData);
            }

            CartItem::where('user_id', auth()->id())->delete();

            return $order;
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan ' . $order->order_number . ' berhasil dibuat! Terima kasih sudah berbelanja.');
    }
}