<p class="text-[10px] text-gray-400 uppercase tracking-wider px-2 mb-1">
    Manager Menu
</p>

<a href="{{ route('manager.dashboard') }}"
   class="px-3 py-2 rounded-lg hover:bg-gray-100">
    Dashboard
</a>

<a href="{{ route('manager.transactions') }}"
   class="px-3 py-2 rounded-lg hover:bg-gray-100">
    Transaksi
</a>

<a href="{{ route('manager.stocks') }}"
   class="px-3 py-2 rounded-lg hover:bg-gray-100">
    Stok Cabang
</a>

<a href="{{ route('manager.employees') }}"
   class="px-3 py-2 rounded-lg hover:bg-gray-100">
    Karyawan Cabang
</a>

<a href="{{ route('manager.reports') }}"
   class="px-3 py-2 rounded-lg hover:bg-gray-100">
    Cetak Laporan
</a>