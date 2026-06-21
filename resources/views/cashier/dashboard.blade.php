dashboard.blade.php
@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Terminal Kasir</h2>
        <p class="text-xs text-slate-400 mt-0.5">Pantau ringkasan performa penjualan dan entri transaksi harian Anda.</p>
    </div>

    <a href="{{ route('cashier.transaction') }}"
       class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition-all shadow-sm shadow-indigo-100 hover:shadow-indigo-200">
        <i data-lucide="plus-circle" class="w-4 h-4"></i>
        Buat Transaksi Baru
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="bg-white border border-slate-200/70 rounded-2xl p-6 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nota Selesai Hari Ini</h3>
            <p class="text-3xl font-black text-slate-900 mt-2 tracking-tight">
                {{ $todayTransaction }} <span class="text-sm font-medium text-slate-400">Transaksi</span>
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <i data-lucide="shopping-bag" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white border border-slate-200/70 rounded-2xl p-6 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Setoran Anda</h3>
            <p class="text-3xl font-black text-slate-900 mt-2 tracking-tight">
                Rp {{ number_format($todayRevenue,0,',','.') }}
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <i data-lucide="wallet" class="w-6 h-6"></i>
        </div>
    </div>

</div>

@endsection
