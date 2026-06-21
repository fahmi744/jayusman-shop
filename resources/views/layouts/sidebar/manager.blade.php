<p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider px-3 mb-2">
    Manager Menu
</p>

<div class="space-y-1 flex flex-col">
    <a href="{{ route('manager.dashboard') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
        Dashboard
    </a>

    <a href="{{ route('manager.transactions') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="receipt" class="w-4 h-4"></i>
        Transaksi Cabang
    </a>

    <a href="{{ route('manager.stocks') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="box" class="w-4 h-4"></i>
        Stok Cabang
    </a>

    <a href="{{ route('manager.employees') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="users" class="w-4 h-4"></i>
        Karyawan Cabang
    </a>

    <a href="{{ route('manager.reports') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="printer" class="w-4 h-4"></i>
        Cetak Laporan
    </a>
</div>