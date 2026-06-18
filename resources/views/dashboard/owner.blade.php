{{-- resources/views/dashboard/owner.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Owner — Jayusman Shop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside class="w-56 min-h-screen bg-white border-r border-gray-200 flex flex-col">

        {{-- Brand --}}
        <div class="flex items-center gap-3 px-5 py-5 border-b border-gray-200">
            <div class="w-9 h-9 rounded-xl bg-violet-700 flex items-center justify-center shrink-0">
                <svg width="20" height="20" viewBox="0 0 64 64" fill="none">
                    <path d="M16 24C16 22.9 16.9 22 18 22H46C47.1 22 48 22.9 48 24V24.5C48 25.1 47.7 25.7 47.2 26.1L38 33V44C38 44.8 37.3 45.3 36.6 45.1L27.6 42.1C27.2 42 27 41.6 27 41.2V33L16.8 26.1C16.3 25.7 16 25.1 16 24.5V24Z" fill="white" opacity="0.95"/>
                    <circle cx="46" cy="44" r="8" fill="#FAC775"/>
                </svg>
            </div>
            <div>
                <div class="text-sm font-semibold text-gray-900 leading-tight">Jayusman Shop</div>
                <div class="text-xs text-gray-400">Multi Cabang</div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex flex-col gap-0.5 px-3 pt-4 flex-1">
            <p class="text-[10px] text-gray-400 uppercase tracking-wider px-2 mb-1">Menu</p>

            <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg bg-violet-50 text-violet-800 font-medium text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Cabang
            </a>
            <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Laporan
            </a>
            <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Stok
            </a>
            <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Karyawan
            </a>

            <p class="text-[10px] text-gray-400 uppercase tracking-wider px-2 mt-4 mb-1">Sistem</p>
            <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pengaturan
            </a>
        </nav>

        {{-- User info --}}
        <div class="px-5 py-4 border-t border-gray-200">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-violet-100 text-violet-800 flex items-center justify-center text-xs font-semibold">JY</div>
                <div>
                    <div class="text-sm font-medium text-gray-900 leading-tight">Pak Jayusman</div>
                    <div class="text-xs text-gray-400">Owner</div>
                </div>
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col min-h-screen">

        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-3.5 flex items-center justify-between">
            <div>
                <h1 class="text-base font-semibold text-gray-900">Dashboard Owner</h1>
                <p class="text-xs text-gray-400">Selamat datang, Pak Jayusman</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-red-300 text-red-700 text-sm font-medium hover:bg-red-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Logout
                    </button>
                </form>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 p-6 flex flex-col gap-5">

            {{-- Stat Cards --}}
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="w-9 h-9 rounded-lg bg-violet-100 text-violet-700 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-xs text-gray-500 mb-1">Total Pendapatan</p>
                    <p class="text-lg font-semibold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    <span class="inline-block mt-2 text-[11px] bg-violet-50 text-violet-800 px-2.5 py-0.5 rounded-full">Bulan ini</span>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <p class="text-xs text-gray-500 mb-1">Jumlah Cabang</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $branches->count() }}</p>
                    <span class="inline-block mt-2 text-[11px] bg-blue-50 text-blue-800 px-2.5 py-0.5 rounded-full">Cabang aktif</span>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <p class="text-xs text-gray-500 mb-1">Stok Menipis</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $lowStock->count() }}</p>
                    <span class="inline-block mt-2 text-[11px] bg-amber-50 text-amber-800 px-2.5 py-0.5 rounded-full">Perlu restock</span>
                </div>
            </div>

            {{-- Tables --}}
            <div class="grid grid-cols-2 gap-5">

                {{-- Daftar Cabang --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h2 class="text-sm font-semibold text-gray-900 mb-4">Daftar Cabang</h2>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="text-left text-xs text-gray-400 font-medium pb-3 uppercase tracking-wide">Nama Cabang</th>
                                <th class="text-right text-xs text-gray-400 font-medium pb-3 uppercase tracking-wide">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($branches as $branch)
                            <tr>
                                <td class="py-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                        </div>
                                        <span class="font-medium text-gray-900">{{ $branch->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3 text-right">
                                    <span class="text-xs bg-green-50 text-green-800 px-2.5 py-1 rounded-full font-medium">Aktif</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="py-8 text-center text-gray-400 text-sm">Belum ada cabang</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Stok Menipis --}}
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h2 class="text-sm font-semibold text-gray-900 mb-4">Stok Menipis</h2>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="text-left text-xs text-gray-400 font-medium pb-3 uppercase tracking-wide">Produk</th>
                                <th class="text-right text-xs text-gray-400 font-medium pb-3 uppercase tracking-wide">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($lowStock as $item)
                            <tr>
                                <td class="py-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                        <span class="font-medium text-gray-900">{{ $item->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3 text-right">
                                    @if($item->stock <= 5)
                                        <span class="text-xs bg-red-50 text-red-800 px-2.5 py-1 rounded-full font-medium">{{ $item->stock }} pcs</span>
                                    @else
                                        <span class="text-xs bg-amber-50 text-amber-800 px-2.5 py-1 rounded-full font-medium">{{ $item->stock }} pcs</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="py-8 text-center text-gray-400 text-sm">Semua stok aman</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>