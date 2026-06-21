<p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider px-3 mb-2">
    Gudang Menu
</p>

<div class="space-y-1 flex flex-col">
    <a href="{{ route('warehouse.dashboard') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
        Dashboard
    </a>

    <a href="{{ route('warehouse.stocks_in') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-emerald-600 hover:bg-emerald-50 transition-colors">
        <i data-lucide="arrow-down-left" class="w-4 h-4"></i>
        Barang Masuk
    </a>

    <a href="{{ route('warehouse.stocks_out') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition-colors">
        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
        Barang Keluar
    </a>

    <a href="{{ route('warehouse.stocks') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="package" class="w-4 h-4"></i>
        Stok Barang
    </a>
</div>