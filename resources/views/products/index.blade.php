@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4">
    {{-- Header Section --}}
    <div class="flex justify-between items-center mb-8 no-print">
        <div>
            <h1 class="text-3xl font-black text-slate-900 uppercase tracking-tight">Master Inventory</h1>
            <p class="text-slate-500 text-sm font-medium">Manage all items supplied to the canteen.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="window.print()" class="bg-slate-100 text-slate-700 px-6 py-3 rounded-2xl font-black text-xs uppercase hover:bg-slate-200 transition shadow-md flex items-center">
                🖨️ Print List
            </button>
            <a href="{{ route('suppliers.create') }}" class="bg-red-700 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase hover:bg-red-800 transition shadow-lg">
                + Register New Supply
            </a>
        </div>
    </div>

    {{-- Inventory Table --}}
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900 text-slate-400 text-[10px] uppercase font-black tracking-[0.2em]">
                    <th class="px-8 py-5">Product Info</th>
                    <th class="px-8 py-5">Supplier / Source</th>
                    <th class="px-8 py-5 text-center">Price</th>
                    <th class="px-8 py-5 text-center">Stock Level</th>
                    <th class="px-8 py-5 text-right no-print">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $product)
                <tr class="hover:bg-slate-50/80 transition-all duration-200">
                    <td class="px-8 py-6">
                        <div class="font-black text-slate-800 text-lg leading-tight">{{ $product->product_name }}</div>
                        <div class="text-[10px] text-red-600 font-mono font-bold mt-1 uppercase tracking-tighter">{{ $product->product_code }}</div>
                    </td>
                    <td class="px-8 py-6">
                        @if($product->supplier)
                            <div class="font-bold text-slate-700">{{ $product->supplier->supplier_name }}</div>
                            <div class="text-[10px] uppercase text-slate-400 font-black">Verified Vendor</div>
                        @else
                            <span class="text-slate-300 italic text-sm">No Supplier Linked</span>
                        @endif
                    </td>
                    <td class="px-8 py-6 text-center">
                        <span class="font-mono font-black text-slate-900 text-base">₱{{ number_format($product->price, 2) }}</span>
                    </td>
                    <td class="px-8 py-6 text-center">
                        {{-- Low Stock Alert Logic --}}
                        @if($product->quantity <= 10)
                            <div class="flex flex-col items-center">
                                <span class="inline-block px-4 py-1.5 rounded-xl bg-red-100 text-red-700 font-black text-xs uppercase animate-pulse border border-red-200">
                                    {{ $product->quantity }} Units
                                </span>
                                <span class="text-[9px] font-black text-red-500 uppercase mt-1 tracking-widest">Low Stock</span>
                            </div>
                        @else
                            <span class="inline-block px-4 py-1.5 rounded-xl bg-slate-100 text-slate-700 font-black text-xs uppercase">
                                {{ $product->quantity }} Units
                            </span>
                        @endif
                    </td>
                    <td class="px-8 py-6 text-right no-print">
                        <div class="flex justify-end items-center gap-3">
                            {{-- Edit: Takes you to the Supplier screen to update both --}}
                            <a href="{{ route('suppliers.edit', $product->supplier_id) }}" class="p-2.5 bg-slate-50 text-slate-600 hover:text-red-700 hover:bg-red-50 rounded-xl transition-all" title="Edit Item">
                                ✏️
                            </a>

                            {{-- Delete: Form with Javascript Confirmation --}}
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Remove this product from the inventory list?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2.5 bg-slate-50 text-slate-400 hover:text-white hover:bg-red-600 rounded-xl transition-all" title="Delete Item">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-24 text-center">
                        <div class="text-slate-200 text-6xl mb-4">📦</div>
                        <p class="text-slate-400 italic font-bold text-lg">Inventory is currently empty.</p>
                        <p class="text-slate-400 text-xs uppercase mt-1 tracking-widest">Register a supplier to begin tracking products.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Print Specific Styling --}}
<style>
    @media print {
        .no-print { display: none !important; }
        body { background-color: white !important; }
        .shadow-xl { box-shadow: none !important; border: 1px solid #e2e8f0 !important; }
        .bg-slate-900 { background-color: #0f172a !important; -webkit-print-color-adjust: exact; }
        .animate-pulse { animation: none !important; }
    }
</style>
@endsection