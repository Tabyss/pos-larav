<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS - Inventory & Kasir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
</head>

<body class="bg-gray-100 text-gray-800 pb-20 md:pb-0">
    <nav class="bg-indigo-600 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('pos.index') }}" class="font-bold text-lg">POS</a>
            <div class="flex items-center space-x-4 text-sm font-medium">
                <a href="{{ route('pos.index') }}" class="hover:underline {{ request()->routeIs('pos.*') ? 'underline font-bold' : '' }}">Kasir</a>

                @if(auth()->user()->role === 'owner')
                <a href="{{ route('products.index') }}" class="hover:underline {{ request()->routeIs('products.*') ? 'underline font-bold' : '' }}">Stok Barang</a>
                <a href="{{ route('reports.index') }}" class="hover:underline {{ request()->routeIs('reports.*') ? 'underline font-bold' : '' }}">Laba Rugi</a>
                <a href="{{ route('users.index') }}" class="hover:underline {{ request()->routeIs('users.*') ? 'underline font-bold' : '' }}">Akun</a>
                @endif


                <span class="hidden sm:inline text-xs bg-indigo-500 px-2 py-1 rounded">
                    {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                </span>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2.5 py-1 rounded text-xs font-bold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>


    <main class="max-w-6xl mx-auto p-4">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
        @endif

        @yield('content')
    </main>
</body>

</html>