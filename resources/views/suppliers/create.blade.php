@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <form action="{{ route('suppliers.store') }}" method="POST" class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-200">
        @csrf
        <div class="p-10">
            <h2 class="text-2xl font-black text-slate-900 mb-8 uppercase tracking-tight text-center">Register Supplier & Initial Product</h2>

            <div class="grid grid-cols-2 gap-8">
                {{-- LEFT SIDE: SUPPLIER DETAILS --}}
                <div class="space-y-4">
                    <p class="text-[10px] font-black text-red-600 uppercase tracking-widest mb-2">Supplier Details</p>
                    
                    {{-- Supplier Name --}}
                    <div>
                        <input type="text" name="supplier_name" value="{{ old('supplier_name') }}" 
                            placeholder="e.g. Wesley Arcayna" 
                            class="w-full p-4 bg-slate-50 border rounded-xl outline-none transition-all 
                            @error('supplier_name') border-red-500 ring-1 ring-red-500 @else border-slate-200 focus:border-red-700 @enderror">
                        @error('supplier_name') 
                            <p class="text-[10px] text-red-600 font-bold mt-1 uppercase">Wrong Details: {{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- Contact Person --}}
                    <div>
                        <input type="text" name="contact_person" value="{{ old('contact_person') }}" 
                            placeholder="e.g. Juan Dela Cruz"
                            class="w-full p-4 bg-slate-50 border rounded-xl outline-none transition-all 
                            @error('contact_person') border-red-500 ring-1 ring-red-500 @else border-slate-200 focus:border-red-700 @enderror">
                        @error('contact_person') 
                            <p class="text-[10px] text-red-600 font-bold mt-1 uppercase">Wrong Details</p> 
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <input type="text" name="phone" value="{{ old('phone') }}" 
                            placeholder="e.g. 09876543210"
                            class="w-full p-4 bg-slate-50 border rounded-xl outline-none transition-all 
                            @error('phone') border-red-500 ring-1 ring-red-500 @else border-slate-200 focus:border-red-700 @enderror">
                        @error('phone') 
                            <p class="text-[10px] text-red-600 font-bold mt-1 uppercase">Wrong Details</p> 
                        @enderror
                    </div>
                </div>

                {{-- RIGHT SIDE: PRODUCT DETAILS --}}
                <div class="space-y-4">
                    <p class="text-[10px] font-black text-red-600 uppercase tracking-widest mb-2">Product Details</p>
                    
                    {{-- Product Name --}}
                    <div>
                        <input type="text" name="product_name" value="{{ old('product_name') }}" 
                            placeholder="e.g. Canton Noodles"
                            class="w-full p-4 bg-slate-50 border rounded-xl outline-none transition-all 
                            @error('product_name') border-red-500 ring-1 ring-red-500 @else border-slate-200 focus:border-red-700 @enderror">
                        @error('product_name') 
                            <p class="text-[10px] text-red-600 font-bold mt-1 uppercase">Wrong Details</p> 
                        @enderror
                    </div>

                    {{-- Product Code --}}
                    <div>
                        <input type="text" name="product_code" value="{{ old('product_code') }}" 
                            placeholder="e.g. PRD-101"
                            class="w-full p-4 bg-slate-50 border rounded-xl outline-none transition-all 
                            @error('product_code') border-red-500 ring-1 ring-red-500 @else border-slate-200 focus:border-red-700 @enderror">
                        @error('product_code') 
                            <p class="text-[10px] text-red-600 font-bold mt-1 uppercase">Wrong Details</p> 
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        {{-- Price --}}
                        <div>
                            <input type="number" name="price" value="{{ old('price') }}" 
                                placeholder="Price (e.g. 35)"
                                class="w-full p-4 bg-slate-50 border rounded-xl outline-none transition-all 
                                @error('price') border-red-500 ring-1 ring-red-500 @else border-slate-200 focus:border-red-700 @enderror">
                        </div>
                        {{-- Quantity --}}
                        <div>
                            <input type="number" name="quantity" value="{{ old('quantity') }}" 
                                placeholder="Qty (e.g. 50)"
                                class="w-full p-4 bg-slate-50 border rounded-xl outline-none transition-all 
                                @error('quantity') border-red-500 ring-1 ring-red-500 @else border-slate-200 focus:border-red-700 @enderror">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full mt-10 bg-red-700 text-white p-5 rounded-2xl font-black uppercase hover:bg-red-800 transition shadow-lg tracking-widest">
                SAVE
            </button>
        </div>
    </form>
</div>
@endsection