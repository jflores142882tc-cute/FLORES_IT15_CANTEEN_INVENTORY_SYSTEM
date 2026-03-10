<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('stocks.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        // Rule 1 & 2: Unique reference and quantity > 0
        $request->validate([
            'delivery_reference' => 'required|unique:stock_entries,delivery_reference',
            'quantity' => 'required|integer|min:1', 
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        // Rule 3: Use a Transaction to ensure both records update or none do
        DB::transaction(function () use ($request) {
            // Create the stock entry
            StockEntry::create($request->all());

            // Automatically increase current_stock
            $product = Product::find($request->product_id);
            $product->increment('current_stock', $request->quantity);
        });

        return redirect()->route('dashboard')->with('success', 'Stock updated successfully!');
    }
}