<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SupplierController extends Controller
{
    // 1. List all suppliers
    public function index()
    {
        $suppliers = Supplier::withCount('products')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    // 2. Show the registration form
    public function create() 
    {
        return view('suppliers.create'); 
    }

    // 3. Save new Supplier + Product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_name'  => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'product_name'   => 'required|string|max:255',
            'product_code'   => 'required|unique:products,product_code',
            'price'          => 'required|numeric|min:0',
            'quantity'       => 'required|integer|min:0',
        ]);

        try {
            // Use a Transaction to ensure both records save or none at all
            return DB::transaction(function () use ($validated) {
                
                // 1. Create Supplier
                $supplier = Supplier::create([
                    'supplier_name'  => $validated['supplier_name'],
                    'contact_person' => $validated['contact_person'],
                    'phone'          => $validated['phone'],
                    'supplier_code'  => 'SUP-' . strtoupper(substr(md5(time()), 0, 6)),
                ]);

                // 2. Create Initial Product linked to this supplier
                $supplier->products()->create([
                    'product_code' => $validated['product_code'],
                    'product_name' => $validated['product_name'],
                    'price'        => $validated['price'],
                    'quantity'     => $validated['quantity'],
                ]);

                return redirect()->route('suppliers.index')
                    ->with('success', 'Supplier and Initial Product registered successfully!');
            });

        } catch (\Exception $e) {
            Log::error("Supplier Store Error: " . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to save data: ' . $e->getMessage());
        }
    }

    // 4. Update existing Supplier + their first Product
    public function update(Request $request, $id) 
    {
        $request->validate([
            'supplier_name'  => 'required',
            'contact_person' => 'required',
            'phone'          => 'required',
            'product_name'   => 'required',
            'price'          => 'required|numeric',
            'quantity'       => 'required|integer',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $supplier = Supplier::findOrFail($id);
                
                // Update Supplier Info
                $supplier->update($request->only(['supplier_name', 'contact_person', 'phone']));

                // Update the associated Product (assuming one-to-one for this form)
                $product = $supplier->products()->first();
                if ($product) {
                    $product->update([
                        'product_name' => $request->product_name,
                        'price'        => $request->price,
                        'quantity'     => $request->quantity,
                    ]);
                }
            });

            return redirect()->route('suppliers.index')->with('success', 'Updated Successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }

    // 5. View Profile
    public function show($id)
    {
        // Eager load products for better performance
        $supplier = Supplier::with('products')->findOrFail($id);
        return view('suppliers.show', compact('supplier'));
    }

    // 6. Show Edit Form
    public function edit($id)
    {
        $supplier = Supplier::with('products')->findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    
    public function destroy($id)
{
    try {
        DB::transaction(function () use ($id) {
            $supplier = Supplier::findOrFail($id);

            // Manual cleanup of products just in case cascade isn't set in DB
            $supplier->products()->delete();

            // Delete the supplier
            $supplier->delete();
        });

        return redirect()->route('suppliers.index')->with('success', 'Supplier and all associated products deleted.');
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Delete failed: ' . $e->getMessage());
    }
}
}