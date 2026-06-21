@extends('layouts.app')

@section('title', 'Dashboard Manager')

@section('content')

<div class="mb-6">
    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Selamat Datang, Manager</h2>
    <p class="text-xs text-slate-400 mt-0.5">Berikut adalah ringkasan operasional harian di cabang penugasan Anda.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

    <div class="bg-white border border-slate-200/70 rounded-2xl p-5 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Penjualan Hari Ini</h3>
            <p class="text-2xl font-black text-slate-900 mt-2">
                Rp {{ number_format($todayRevenue,0,',','.') }}
            </p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <i data-lucide="banknote" class="w-5 h-5"></i>
        </div>
    </div>

    <div class="bg-white border border-slate-200/70 rounded-2xl p-5 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Transaksi Hari Ini</h3>
            <p class="text-2xl font-black text-slate-900 mt-2">
                {{ $transactionCount }}
            </p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
        </div>
    </div>

    <div class="bg-white border border-slate-200/70 rounded-2xl p-5 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Stok Menipis</h3>
            <p class="text-2xl font-black {{ $lowStock > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-2">
                {{ $lowStock }}
            </p>
        </div>
        <div class="w-10 h-10 rounded-xl {{ $lowStock > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center shrink-0">
            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
        </div>
    </div>

    <div class="bg-white border border-slate-200/70 rounded-2xl p-5 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Karyawan Aktif</h3>
            <p class="text-2xl font-black text-slate-900 mt-2">
                {{ $employeeCount }}
            </p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <i data-lucide="users" class="w-5 h-5"></i>
        </div>
    </div>

</div>

@endsection