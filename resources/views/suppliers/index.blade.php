@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- Universal Notification System --}}
    @if(session('success'))
        <div id="alert-success" class="mb-6 p-4 bg-emerald-500 text-white rounded-2xl font-bold shadow-lg shadow-emerald-100 flex items-center justify-between transition-all">
            <div class="flex items-center gap-3">
                <span class="bg-white/20 p-1 rounded-full text-xs">✓</span>
                {{ session('success') }}
            </div>
            <button onclick="document.getElementById('alert-success').remove()" class="text-white/50 hover:text-white text-xl">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div id="alert-error" class="mb-6 p-4 bg-red-600 text-white rounded-2xl font-bold shadow-lg shadow-red-100 flex items-center justify-between transition-all">
            <div class="flex items-center gap-3">
                <span class="bg-white/20 p-1 rounded-full text-xs">✕</span>
                {{ session('error') }}
            </div>
            <button onclick="document.getElementById('alert-error').remove()" class="text-white/50 hover:text-white text-xl">&times;</button>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
        <div>
            <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tight">Suppliers</h2>
            <p class="text-sm text-slate-500 font-medium">Manage your canteen's supply partners and their catalogs.</p>
        </div>
        <a href="{{ route('suppliers.create') }}" class="bg-red-700 hover:bg-red-800 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-red-200 transition-all active:scale-95">
            + Register Supplier
        </a>
    </div>

    {{-- Table Container --}}
    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-900 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                    <tr>
                        <th class="px-8 py-6">Company Name</th>
                        <th class="px-8 py-6">Contact Person</th>
                        <th class="px-8 py-6">Phone Number</th>
                        <th class="px-8 py-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $supplier)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-8 py-6">
                            <div class="font-black text-slate-900">{{ $supplier->supplier_name }}</div>
                            <div class="text-[10px] font-mono text-slate-400 mt-1 uppercase">{{ $supplier->supplier_code }}</div>
                        </td>
                        <td class="px-8 py-6 text-slate-600 font-bold uppercase text-xs tracking-tight">
                            {{ $supplier->contact_person }}
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 bg-slate-100 rounded-lg font-mono text-slate-600 text-sm">
                                {{ $supplier->phone }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex justify-end items-center gap-6">
                                {{-- View Profile --}}
                                <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-[10px] font-black text-slate-400 uppercase hover:text-slate-900 transition-colors">Profile</a>
                                
                                {{-- Edit --}}
                                <a href="{{ route('suppliers.edit', $supplier->id) }}" class="text-[10px] font-black text-blue-600 uppercase hover:text-blue-800 transition-colors">Edit</a>

                                {{-- Delete --}}
                                <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('WARNING: Deleting this supplier will also delete all their registered products. Proceed?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[10px] font-black text-red-500 uppercase hover:text-red-700 transition-colors">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-24 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-4xl mb-4">🏢</span>
                                <p class="text-slate-400 italic font-medium">No suppliers found in the database.</p>
                                <a href="{{ route('suppliers.create') }}" class="mt-4 text-red-600 font-black text-xs uppercase underline">Add your first supplier</a>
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