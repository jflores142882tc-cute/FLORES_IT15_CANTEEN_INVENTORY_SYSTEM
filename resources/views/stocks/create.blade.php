<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Stock Delivery | Flores Canteen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <aside class="w-64 bg-[#1a1c23] text-white flex flex-col hidden md:flex">
        <div class="p-6 border-b border-gray-800">
            <h1 class="text-xl font-black tracking-tighter text-white">
                FLORES <span class="text-red-600">CANTEEN</span>
            </h1>
        </div>
        
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-gray-400 hover:text-white hover:bg-gray-800 rounded-lg transition">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('suppliers.index') }}" class="flex items-center px-4 py-3 text-gray-400 hover:text-white hover:bg-gray-800 rounded-lg transition">
                <span>Suppliers</span>
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3 bg-red-700 text-white rounded-lg transition">
                <span>Inventory</span>
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-10">
            <h2 class="text-xl font-bold text-gray-900 uppercase tracking-tight">System Modules</h2>
        </header>

        <div class="p-10 overflow-y-auto flex justify-center">
            <div class="w-full max-w-lg bg-white p-8 rounded-2xl shadow-xl border border-gray-200">
                
                <div class="mb-8">
                    <h3 class="text-2xl font-black text-gray-900 flex items-center gap-3">
                        <span class="w-2 h-8 bg-red-700 rounded-full"></span>
                        NEW STOCK DELIVERY
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">Fill out the form to increase product stock levels.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-700 text-red-700 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('stocks.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Select Product</label>
                        <select name="product_id" required class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-700 outline-none transition cursor-pointer">
                            <option value="" disabled selected>Choose a product...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} (Current: {{ $product->current_stock }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Select Supplier</label>
                        <select name="supplier_id" required class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-700 outline-none transition cursor-pointer">
                            <option value="" disabled selected>Choose a supplier...</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Reference #</label>
                            <input type="text" name="delivery_reference" placeholder="e.g. DEL-1001" required 
                                   class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-red-700 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Quantity to Add</label>
                            <input type="number" name="quantity" min="1" placeholder="0" required 
                                   class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-red-700 transition">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-4 bg-red-700 text-white font-black rounded-xl hover:bg-red-800 transition transform active:scale-95 shadow-lg shadow-red-900/20 uppercase tracking-widest">
                            Confirm Delivery
                        </button>
                        <a href="{{ route('dashboard') }}" class="block text-center mt-4 text-xs font-bold text-gray-400 hover:text-red-700 transition uppercase">
                            Cancel and Go Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>