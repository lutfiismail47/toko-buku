<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Fitur ini hanya bisa diakses setelah login.');
        }

        $cartItems = CartItem::with('book.category')
            ->where('user_id', auth()->id())
            ->get();

        $items = [];
        $subtotal = 0;

        foreach ($cartItems as $cartItem) {
            $book = $cartItem->book;
            if (!$book || $book->stock <= 0) {
                $cartItem->delete();
                continue;
            }

            $qty = min($cartItem->qty, $book->stock);
            if ($qty !== $cartItem->qty) {
                $cartItem->update(['qty' => $qty]);
            }

            $lineTotal = $book->price * $qty;
            $subtotal += $lineTotal;

            $items[] = [
                'book' => $book,
                'qty' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request, Book $book)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Fitur ini hanya bisa diakses setelah login.');
        }

        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        $qty = max(1, (int) $request->input('qty', 1));

        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->first();

        if ($cartItem) {
            $cartItem->update([
                'qty' => min($cartItem->qty + $qty, $book->stock),
            ]);
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'book_id' => $book->id,
                'qty' => min($qty, $book->stock),
            ]);
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('cart.index');
        }

        return back()->with('success', '"' . $book->title . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Book $book)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Fitur ini hanya bisa diakses setelah login.');
        }

        $qty = (int) $request->input('qty', 1);

        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->first();

        if ($cartItem) {
            if ($qty <= 0) {
                $cartItem->delete();
            } else {
                $cartItem->update([
                    'qty' => min($qty, max(1, $book->stock)),
                ]);
            }
        }

        return back()->with('success', 'Jumlah buku diperbarui.');
    }

    public function remove(Book $book)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Fitur ini hanya bisa diakses setelah login.');
        }

        CartItem::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->delete();

        return back()->with('success', '"' . $book->title . '" dihapus dari keranjang.');
    }
}