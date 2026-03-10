@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    {{-- Header Section --}}
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tight">Dashboard</h2>
        <p class="text-sm text-slate-500 font-medium">Welcome back, Admin. Here is what's happening today.</p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        {{-- Total Products Card --}}
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Unique Products</span>
                <div class="h-8 w-8 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>
            <h3 class="text-4xl font-black text-slate-900">{{ $stats['total_items'] }}</h3>
        </div>

        {{-- Active Suppliers Card --}}
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Active Suppliers</span>
                <div class="h-8 w-8 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>
            <h3 class="text-4xl font-black text-slate-900">{{ $stats['suppliers'] }}</h3>
        </div>

        {{-- Low Stock Alert Card --}}
        <div class="bg-white p-8 rounded-3xl shadow-sm border {{ $stats['low_stock'] > 0 ? 'border-red-200 bg-red-50/20' : 'border-slate-200' }} hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <span class="text-[10px] font-black {{ $stats['low_stock'] > 0 ? 'text-red-500' : 'text-slate-400' }} uppercase tracking-[0.2em]">Low Stock Alerts</span>
                <div class="h-8 w-8 {{ $stats['low_stock'] > 0 ? 'bg-red-100 text-red-600 animate-pulse' : 'bg-slate-100 text-slate-400' }} rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>
            <h3 class="text-4xl font-black {{ $stats['low_stock'] > 0 ? 'text-red-600' : 'text-slate-900' }}">{{ $stats['low_stock'] }}</h3>
        </div>
    </div>

    {{-- Inventory Quick View --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest">Low Stock Overview</h4>
            <a href="{{ route('products.index') }}" class="text-[10px] font-black text-red-600 uppercase hover:text-red-700 transition">View Full Inventory</a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-white text-[10px] font-black text-slate-400 uppercase tracking-[0.1em]">
                    <tr>
                        <th class="px-8 py-5">Product Name</th>
                        <th class="px-8 py-5 text-center">Current Quantity</th>
                        <th class="px-8 py-5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    {{-- Note: We are fetching these from the database directly or you can pass them from the controller --}}
                    @forelse(\App\Models\Product::where('quantity', '<=', 10)->limit(5)->get() as $product)
                    <tr class="hover:bg-red-50/30 transition-colors">
                        <td class="px-8 py-5">
                            <div class="font-bold text-slate-900">{{ $product->product_name }}</div>
                            <div class="text-[10px] font-mono text-red-600 uppercase">{{ $product->product_code }}</div>
                        </td>
                        <td class="px-8 py-5 text-center font-black text-slate-700">
                            {{ $product->quantity }} Units
                        </td>
                        <td class="px-8 py-5 text-right">
                            <span class="px-3 py-1 bg-red-100 text-red-700 font-black text-[10px] uppercase rounded-full">
                                Needs Restock
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-3xl mb-2">✅</span>
                                <p class="text-slate-400 italic text-sm">All products are adequately stocked.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection