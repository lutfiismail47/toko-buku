<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Book;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\OrderController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [BookController::class, 'index'])->name('catalog');
Route::get('/buku/{book}', [BookController::class, 'show'])->name('books.show');

// Kontak & Tentang
Route::view('/tentang', 'about')->name('about');
Route::post('/kontak', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:150',
        'message' => 'required|string|max:1000',
    ]);

    return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih telah menghubungi Pustaka Ilmu!');
})->name('contact.send');

// Keranjang
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{book}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/update/{book}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{book}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout & Pesanan Saya
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Live Search Dropdown (Navbar)
Route::get('/search-suggest', function (Request $request) {
    $q = trim($request->query('q', ''));
    if ($q === '') {
        return response()->json([]);
    }

    $books = Book::query()
        ->where('title', 'like', "%{$q}%")
        ->orWhere('author', 'like', "%{$q}%")
        ->limit(6)
        ->get(['id', 'title', 'author', 'price', 'cover'])
        ->map(function ($book) {
            $coverUrl = null;
            if ($book->cover) {
                if (Str::startsWith($book->cover, ['http://', 'https://'])) {
                    $coverUrl = $book->cover;
                } elseif (file_exists(public_path($book->cover))) {
                    $coverUrl = asset($book->cover);
                } else {
                    $coverUrl = asset('storage/' . $book->cover);
                }
            }

            return [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'price_formatted' => 'Rp ' . number_format($book->price, 0, ',', '.'),
                'cover_url' => $coverUrl,
                'url' => route('books.show', $book),
            ];
        });

    return response()->json($books);
})->name('search.suggest');

// Auth (Login & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Daftar 
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('guest');

// Admin
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('books', AdminBookController::class)->except(['show']);
    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::patch('/customers/{customer}/toggle-status', [AdminCustomerController::class, 'toggleStatus'])->name('customers.toggleStatus');
});