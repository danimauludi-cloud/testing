<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Tampilkan toko untuk user
    public function index()
    {
        $categories = Category::all();
        $products = Product::where('stock', '>', 0)->paginate(12);
        return view('shop.index', compact('categories', 'products'));
    }

    // Filter produk berdasarkan kategori
    public function filterByCategory(Category $category)
    {
        $categories = Category::all();
        $products = $category->products()->where('stock', '>', 0)->paginate(12);
        
        return view('shop.index', compact('categories', 'products'));
    }
}
