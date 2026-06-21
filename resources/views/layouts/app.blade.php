<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jayusman Shop</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script> <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex antialiased">

    {{-- SIDEBAR --}}
    <aside class="w-64 min-h-screen bg-white border-r border-slate-200/80 flex flex-col sticky top-0">

        <div class="flex items-center gap-3 px-6 py-5 border-b border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center shadow-md shadow-indigo-100 shrink-0">
                <span class="text-white font-bold text-lg tracking-wider">J</span>
            </div>

            <div>
                <div class="text-sm font-bold text-slate-900 tracking-tight">
                    Jayusman Shop
                </div>
                <div class="text-xs font-medium text-slate-400 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Multi Cabang
                </div>
            </div>
        </div>

        {{-- MENU --}}
        <nav class="flex flex-col gap-1.5 px-4 pt-6 flex-1 overflow-y-auto">
            @if(auth()->user()->role == 'owner')
                @include('layouts.sidebar.owner')
            @endif

            @if(auth()->user()->role == 'manager')
                @include('layouts.sidebar.manager')
            @endif

            @if(auth()->user()->role == 'supervisor')
                @include('layouts.sidebar.supervisor')
            @endif

            @if(auth()->user()->role == 'cashier')
                @include('layouts.sidebar.cashier')
            @endif

            @if(auth()->user()->role == 'warehouse')
                @include('layouts.sidebar.warehouse')
            @endif
        </nav>

        {{-- USER PROFILE ACCOUNTS --}}
        <div class="p-4 border-t border-slate-100 bg-slate-50/50 m-3 rounded-xl border border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-sm shadow-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>

                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-slate-900 truncate">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="text-xs font-medium text-indigo-600/80 mt-0.5 flex items-center gap-1">
                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                        {{ ucfirst(auth()->user()->role) }}
                    </div>
                </div>
            </div>
        </div>

    </aside>

    {{-- MAIN CONTAINER --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- TOPBAR --}}
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/60 px-8 py-4 flex items-center justify-between sticky top-0 z-10">
            <div>
                <h1 class="font-bold text-xl text-slate-900 tracking-tight">
                    @yield('title')
                </h1>
                <p class="text-xs font-medium text-slate-400 mt-0.5 flex items-center gap-1">
                    <span>Selamat bekerja kembali,</span> 
                    <span class="text-slate-600 font-semibold">{{ auth()->user()->name }}</span>
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="group flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:text-rose-600 hover:border-rose-200 hover:bg-rose-50/50 transition-all duration-200 cursor-pointer">
                    <i data-lucide="log-out" class="w-4 h-4 text-slate-400 group-hover:text-rose-500 transition-colors"></i>
                    Keluar
                </button>
            </form>
        </header>

        {{-- CONTENT RECEPTACLE --}}
        <main class="flex-1 p-8 max-w-[1600px] w-full mx-auto">
            @yield('content')
        </main>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>