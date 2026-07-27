<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Menampilkan produk yang diset 'Tersedia' terlebih dahulu di atas
        $products = Product::orderBy('is_available', 'desc')
            ->latest()
            ->paginate(12);

        return view('pages.products.index', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $otherProducts = Product::where('id', '!=', $product->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        return view('pages.products.show', compact('product', 'otherProducts'));
    }
}
