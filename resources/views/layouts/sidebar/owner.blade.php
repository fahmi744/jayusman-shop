<p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest px-3 mb-2 flex items-center gap-2">
    <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
    Navigasi Utama
</p>

<a href="{{ route('dashboard') }}"
   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-200 
   {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
    Dashboard
</a>

<a href="{{ route('branches.index') }}"
   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-200 
   {{ request()->routeIs('branches.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
    <i data-lucide="store" class="w-4 h-4"></i>
    Daftar Cabang
</a>

<a href="{{ route('employees.index') }}"
   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-200 
   {{ request()->routeIs('employees.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
    <i data-lucide="users" class="w-4 h-4"></i>
    Kelola Karyawan
</a>

<a href="{{ route('products.index') }}"
   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-200 
   {{ request()->routeIs('products.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
    <i data-lucide="package" class="w-4 h-4"></i>
    Manajemen Produk
</a>

<a href="{{ route('owner.reports') }}"
   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-200 
   {{ request()->routeIs('owner.reports*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
    <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
    Laporan Finansial
</a>