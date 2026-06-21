<p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider px-3 mb-2">
    Supervisor Menu
</p>

<div class="space-y-1 flex flex-col">
    <a href="{{ route('dashboard') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
        Dashboard
    </a>

    <a href="{{ route('supervisor.transactions') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="activity" class="w-4 h-4"></i>
        Monitoring Transaksi
    </a>

    <a href="{{ route('supervisor.reports') }}"
    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
        <i data-lucide="file-text" class="w-4 h-4"></i>
        Laporan Transaksi
    </a>
</div>