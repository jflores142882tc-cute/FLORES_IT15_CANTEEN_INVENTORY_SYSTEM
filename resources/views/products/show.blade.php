@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <a href="/products" class="text-red-600 hover:text-red-800 font-bold mb-6 inline-block transition">&larr; Back to Inventory</a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white shadow-xl rounded-xl p-8 border-t-8 border-red-700">
            <h2 class="text-gray-400 text-xs uppercase font-black tracking-widest mb-2">Product Information</h2>
            <h1 class="text-4xl font-extrabold text-gray-900 mb-6">{{ $product->product_name }}</h1>
            
            <div class="space-y-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold">Item Code</p>
                    <p class="text-xl font-mono text-red-600 font-bold">{{ $product->product_code }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-bold">Unit Price</p>
                    <p class="text-2xl font-bold text-gray-800">₱{{ number_format($product->price, 2) }}</p>
                </div>
                <div class="bg-gray-900 rounded-lg p-4 text-white">
                    <p class="text-xs opacity-70 uppercase font-bold">Total Current Stock</p>
                    <p class="text-3xl font-black">{{ $product->current_stock }} <span class="text-sm font-normal opacity-50 text-white">Units</span></p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white shadow-xl rounded-xl overflow-hidden">
            <div class="bg-gray-800 px-8 py-5">
                <h2 class="text-white font-bold uppercase tracking-wider flex items-center">
                    <span class="mr-2">🚚</span> Delivery & Stock History
                </h2>
            </div>
            <div class="p-8">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase font-bold border-b-2 border-gray-100">
                            <th class="pb-4">Supplier</th>
                            <th class="pb-4">Quantity Added</th>
                            <th class="pb-4">Reference No.</th>
                            <th class="pb-4">Arrival Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($product->suppliers as $supplier)
                        <tr class="hover:bg-red-50 transition duration-150">
                            <td class="py-5 font-bold text-gray-800">{{ $supplier->supplier_name }}</td>
                            <td class="py-5">
                                <span class="text-green-600 font-black">+{{ $supplier->pivot->quantity }}</span>
                            </td>
                            <td class="py-5 font-mono text-xs text-gray-400">{{ $supplier->pivot->delivery_reference }}</td>
                            <td class="py-5 text-sm text-gray-500">{{ $supplier->pivot->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-gray-400 italic">No delivery history recorded for this item.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection