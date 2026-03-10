@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-10">
            <h2 class="text-2xl font-black text-slate-900 mb-8 uppercase text-center">Edit Information</h2>

            <div class="grid grid-cols-2 gap-8">
                <div class="space-y-4">
                    <p class="text-[10px] font-black text-red-600 uppercase tracking-widest">Supplier Details</p>
                    <input type="text" name="supplier_name" value="{{ $supplier->supplier_name }}" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl">
                    <input type="text" name="contact_person" value="{{ $supplier->contact_person }}" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl">
                    <input type="text" name="phone" value="{{ $supplier->phone }}" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl">
                </div>

                <div class="space-y-4">
                    <p class="text-[10px] font-black text-red-600 uppercase tracking-widest">Product Details</p>
                    @php $product = $supplier->products->first(); @endphp
                    <input type="text" name="product_name" value="{{ $product->name ?? '' }}" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl">
                    <input type="number" name="price" value="{{ $product->price ?? '' }}" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl">
                    <input type="number" name="quantity" value="{{ $product->current_stock ?? '' }}" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div class="mt-10 flex gap-4">
                <button type="submit" class="flex-1 bg-red-700 text-white p-5 rounded-2xl font-black uppercase hover:bg-red-800 transition shadow-lg">
                    UPDATE RECORD
                </button>
                <a href="{{ route('suppliers.index') }}" class="p-5 text-slate-400 font-black uppercase text-xs flex items-center">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection