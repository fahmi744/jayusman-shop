<p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider px-3 mb-2">
    Kasir Menu
</p>

<div class="space-y-1 flex flex-col">
    <a href="{{ route('cashier.dashboard') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
        Dashboard
    </a>

    <a href="{{ route('cashier.transaction') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="calculator" class="w-4 h-4"></i>
        Transaksi Penjualan
    </a>
</div>