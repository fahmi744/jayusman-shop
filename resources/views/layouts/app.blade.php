<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jayusman Shop</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside class="w-56 min-h-screen bg-white border-r border-gray-200 flex flex-col">

        <div class="flex items-center gap-3 px-5 py-5 border-b border-gray-200">
            <div class="w-9 h-9 rounded-xl bg-violet-700 flex items-center justify-center shrink-0">
                <span class="text-white font-bold">J</span>
            </div>

            <div>
                <div class="text-sm font-semibold text-gray-900">
                    Jayusman Shop
                </div>

                <div class="text-xs text-gray-400">
                    Multi Cabang
                </div>
            </div>
        </div>

        {{-- MENU --}}
        <nav class="flex flex-col gap-1 px-3 pt-4 flex-1">

            <p class="text-[10px] text-gray-400 uppercase tracking-wider px-2 mb-1">
                Menu
            </p>

            <a href="{{ route('dashboard') }}"
                class="px-3 py-2 rounded-lg hover:bg-gray-100">
                Dashboard
            </a>

            <a href="{{ route('branches.index') }}"
                class="px-3 py-2 rounded-lg hover:bg-gray-100">
                Cabang
            </a>

            <a href="#"
                class="px-3 py-2 rounded-lg hover:bg-gray-100">
                Laporan
            </a>

            <a href="#"
                class="px-3 py-2 rounded-lg hover:bg-gray-100">
                Stok
            </a>

            <a href="{{ route('employees.index') }}"
                class="px-3 py-2 rounded-lg hover:bg-gray-100">
                Karyawan
            </a>

            <a href="{{ route('products.index') }}"
                class="px-3 py-2 rounded-lg hover:bg-gray-100">
                Produk
            </a>

        </nav>

        {{-- USER --}}
        <div class="px-5 py-4 border-t border-gray-200">

            <div class="flex items-center gap-2">

                <div class="w-8 h-8 rounded-full bg-violet-100 flex items-center justify-center">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>

                <div>
                    <div class="text-sm font-medium">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="text-xs text-gray-400">
                        {{ ucfirst(auth()->user()->role) }}
                    </div>
                </div>

            </div>

        </div>

    </aside>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col">

        {{-- TOPBAR --}}
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">

            <div>
                <h1 class="font-semibold text-lg">
                    @yield('title')
                </h1>

                <p class="text-sm text-gray-400">
                    Selamat datang, {{ auth()->user()->name }}
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg border border-red-300 text-red-600 hover:bg-red-50">

                    Logout

                </button>
            </form>

        </header>

        {{-- CONTENT --}}
        <main class="flex-1 p-6">

            @yield('content')

        </main>

    </div>

</body>
</html>