<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts  = Product::count();
        $totalCategories = Category::count();
        $latestProducts = Product::with('category')->latest()->take(5)->get();

        return view('dashboard.index', compact('totalProducts', 'totalCategories', 'latestProducts'));
    }
}
