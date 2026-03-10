<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flores Canteen | System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <aside class="w-64 bg-[#0f172a] text-white flex flex-col shrink-0">
        <div class="p-6 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 bg-red-600 rounded flex items-center justify-center font-black">F</div>
                <h1 class="text-lg font-black tracking-tighter uppercase">Flores <span class="text-red-500">Canteen</span></h1>
            </div>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 mt-4">
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-red-600 text-white shadow-lg shadow-red-900/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <span class="text-sm font-bold">Dashboard</span>
            </a>

            <a href="{{ route('suppliers.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('suppliers.*') ? 'bg-red-600 text-white shadow-lg shadow-red-900/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <span class="text-sm font-bold">Suppliers</span>
            </a>

            <a href="{{ route('products.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('products.*') ? 'bg-red-600 text-white shadow-lg shadow-red-900/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <span class="text-sm font-bold">Products</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800">
            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mb-4 px-4">Flores System v1.0</p>
            @if (Route::has('logout'))
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="...">Sign Out</button>
    </form>
@else
    <a href="/" class="...">Home</a>
@endif
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <header class="h-16 bg-white border-b flex items-center justify-between px-8 shrink-0">
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                Admin Panel / {{ ucfirst(Request::segment(1) ?? 'Dashboard') }}
            </div>
            
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-xs font-black text-slate-900 leading-none">Admin User</p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Manager</p>
                </div>
                <div class="h-10 w-10 bg-slate-100 rounded-full border-2 border-white shadow-sm flex items-center justify-center text-slate-400 font-bold">A</div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8 bg-slate-50">
            @if(session('success'))
    <div class="container mx-auto px-4 mt-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative font-bold text-sm">
            {{ session('success') }}
        </div>
    </div>
@endif
            @yield('content')
        </main>
    </div>

</body>
</html>