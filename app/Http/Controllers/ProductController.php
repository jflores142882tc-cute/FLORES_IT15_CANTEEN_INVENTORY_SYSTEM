<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Display the list of products
    // Inside App\Http\Controllers\ProductController
public function index()
    {
        // 'with("supplier")' is the magic that connects the names
        $products = Product::with('supplier')->get();
        return view('products.index', compact('products'));
    }

public function show($id) {
    return view('products.show', ['product' => \App\Models\Product::with('suppliers')->findOrFail($id)]);
}
    // Show the form to create a new product
    public function create()
    {
        return view('products.create');
    }
    
    // Store the new product in the database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'current_stock' => 'required|integer|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
                         ->with('success', 'Product added successfully!');
    }
    
}