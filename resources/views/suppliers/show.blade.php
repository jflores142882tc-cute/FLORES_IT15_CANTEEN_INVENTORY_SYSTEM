@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4">
    {{-- Back Button (Hidden during Print) --}}
    <a href="{{ route('suppliers.index') }}" class="no-print group text-slate-500 hover:text-red-700 font-bold mb-6 inline-flex items-center transition-all">
        <span class="mr-2 transform group-hover:-translate-x-1 transition-transform">←</span> 
        Back to Suppliers
    </a>

    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-slate-100">
        {{-- Header Section --}}
        <div class="bg-gradient-to-r from-red-800 to-slate-900 p-10 text-white">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center space-x-6">
                    <div class="h-24 w-24 bg-white/10 backdrop-blur-md rounded-3xl border border-white/20 flex items-center justify-center text-white text-5xl font-black shadow-2xl">
                        {{ substr($supplier->supplier_name, 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-5xl font-black tracking-tight leading-tight">{{ $supplier->supplier_name }}</h1>
                        <div class="flex items-center mt-2">
                            <span class="bg-red-500 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full">Active Provider</span>
                            <span class="ml-3 text-red-200 font-mono text-sm">{{ $supplier->supplier_code }}</span>
                        </div>
                    </div>
                </div>
                
                {{-- Action Buttons (Hidden during Print) --}}
                <div class="no-print flex gap-3">
                    <button onclick="window.print()" class="bg-slate-800 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-700 transition-colors shadow-lg flex items-center">
                        <span class="mr-2">🖨️</span> Print Report
                    </button>
                    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="bg-white text-slate-900 px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-red-50 transition-colors shadow-lg">
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3">
            {{-- Left Column: Contact Info --}}
            <div class="p-10 bg-slate-50 border-r border-slate-100">
                <h3 class="text-slate-400 uppercase text-[10px] font-black mb-8 tracking-[0.2em]">Contact Information</h3>
                <div class="space-y-10">
                    <div>
                        <p class="text-[10px] text-red-600 font-black uppercase mb-1">Contact Person</p>
                        <p class="text-slate-900 font-bold text-xl">{{ $supplier->contact_person }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-red-600 font-black uppercase mb-1">Phone Number</p>
                        <p class="text-slate-900 font-bold text-xl">{{ $supplier->phone }}</p>
                    </div>
                    <div class="pt-6 border-t border-slate-200">
                        <p class="text-[10px] text-slate-400 font-black uppercase mb-4">Account Stats</p>
                        <div class="flex justify-between items-center bg-white p-4 rounded-2xl border border-slate-200">
                            <span class="text-xs font-bold text-slate-500">Total Items</span>
                            <span class="text-lg font-black text-red-700">{{ $supplier->products->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Products Table --}}
            <div class="lg:col-span-2 p-10">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-slate-800 font-black text-2xl flex items-center">
                        <span class="bg-red-100 text-red-700 p-2 rounded-xl mr-3">📦</span> 
                        Supplied Items
                    </h3>
                </div>
                
                <div class="overflow-hidden rounded-2xl border border-slate-100 shadow-sm">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-900 text-slate-400 text-[10px] uppercase font-black tracking-widest">
                                <th class="px-6 py-4">Item Details</th>
                                <th class="px-6 py-4">Current Price</th>
                                <th class="px-6 py-4">Current Stock</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($supplier->products as $product)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-5">
                                    {{-- Uses product_name --}}
                                    <div class="font-black text-slate-800">{{ $product->product_name }}</div>
                                    <div class="text-[10px] text-red-600 font-mono font-bold">{{ $product->product_code }}</div>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="font-mono font-bold text-slate-900">₱{{ number_format($product->price, 2) }}</span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center">
                                        {{-- Uses quantity and checks for Low Stock --}}
                                        @if($product->quantity <= 10)
                                            <span class="text-lg font-black text-red-600 mr-2 animate-pulse">{{ $product->quantity }}</span>
                                            <span class="text-[9px] font-black bg-red-100 text-red-600 px-2 py-0.5 rounded uppercase tracking-tighter">Low Stock</span>
                                        @else
                                            <span class="text-lg font-black text-slate-700 mr-2">{{ $product->quantity }}</span>
                                            <span class="text-[10px] font-black text-slate-400 uppercase">Units</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="py-20 text-center">
                                    <p class="text-slate-400 italic font-medium">No items registered for this supplier.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Print Optimization Styling --}}
<style>
    @media print {
        .no-print, nav, sidebar, footer {
            display: none !important;
        }
        body {
            background-color: white !important;
        }
        .container {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .bg-gradient-to-r {
            background: #800000 !important; /* Maroon for print */
            color: white !important;
            -webkit-print-color-adjust: exact;
        }
        .rounded-3xl, .rounded-2xl {
            border-radius: 0 !important;
        }
        .shadow-2xl, .shadow-sm {
            box-shadow: none !important;
            border: 1px solid #eee !important;
        }
    }
</style>
@endsection