<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $latestBooks = Book::with('category')->where('is_best_seller', false)->latest()->take(4)->get();
        $bestSellers = Book::with('category')->where('is_best_seller', true)->take(4)->get();

        return view('home', compact('categories', 'latestBooks', 'bestSellers'));
    }
}