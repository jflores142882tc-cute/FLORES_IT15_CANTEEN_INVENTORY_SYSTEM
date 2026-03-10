<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockEntry;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $stats = [
        'suppliers'   => \App\Models\Supplier::count(),
        'total_items' => \App\Models\Product::count(),
        'low_stock'   => \App\Models\Product::where('quantity', '<=', 10)->count(),
    ];

    // This now matches the file you just renamed
    return view('dashboard', compact('stats'));
}
}