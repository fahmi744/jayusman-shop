@extends('layouts.app')

@section('title', 'Dashboard Supervisor')

@section('content')

<div class="mb-6">
    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Pantauan Supervisor</h2>
    <p class="text-xs text-slate-400 mt-0.5">Metrik performa cepat aktivitas toko dan total omzet kasir hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="bg-white border border-slate-200/70 rounded-2xl p-6 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Volume Transaksi Hari Ini</h3>
            <p class="text-3xl font-black text-slate-900 mt-2 tracking-tight">
                {{ $todayTransaction }}
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <i data-lucide="shopping-bag" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white border border-slate-200/70 rounded-2xl p-6 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pendapatan Hari Ini</h3>
            <p class="text-3xl font-black text-slate-900 mt-2 tracking-tight">
                Rp {{ number_format($todayRevenue,0,',','.') }}
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <i data-lucide="trending-up" class="w-6 h-6"></i>
        </div>
    </div>

</div>

@endsection