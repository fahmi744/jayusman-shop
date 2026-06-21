@extends('layouts.app')

@section('title', 'Dashboard Gudang')

@section('content')

<div class="mb-6">
    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Logistik & Gudang</h2>
    <p class="text-xs text-slate-400 mt-0.5">Ringkasan kondisi kuantitas muatan inventori komoditas aktif.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="bg-white border border-slate-200/70 rounded-2xl p-6 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Unit Stok</h3>
            <p class="text-3xl font-black text-slate-900 mt-2 tracking-tight">
                {{ $totalStock }}
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <i data-lucide="boxes" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white border border-slate-200/70 rounded-2xl p-6 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Item Menipis (Limit)</h3>
            <p class="text-3xl font-black {{ $lowStock > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-2 tracking-tight">
                {{ $lowStock }}
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl {{ $lowStock > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center shrink-0">
            <i data-lucide="alert-circle" class="w-6 h-6"></i>
        </div>
    </div>

</div>

@endsection