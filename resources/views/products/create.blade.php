<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product | Flores Canteen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 border-l-4 border-red-700 pl-4">Add New Product</h2>
        
        <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Product Name</label>
                <input type="text" name="name" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-700 outline-none" placeholder="e.g. Bottled Water" required>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Price (₱)</label>
                    <input type="number" step="0.01" name="price" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-700 outline-none" placeholder="0.00" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Initial Stock</label>
                    <input type="number" name="current_stock" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-700 outline-none" placeholder="0" required>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-between">
                <a href="{{ route('products.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-red-700 text-white font-bold rounded-lg hover:bg-red-800 transition shadow-lg shadow-red-900/20">
                    SAVE PRODUCT
                </button>
            </div>
        </form>
    </div>
</body>
</html>