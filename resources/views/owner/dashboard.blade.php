@extends('layouts.app')

@section('title', 'Dashboard Ringkasan Bisnis')

@section('content')

{{-- TOP METRICS CARDS --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-sm flex items-center justify-between group hover:border-indigo-200 transition-all duration-200">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                Total Pendapatan
            </p>
            <p class="text-2xl font-bold text-slate-900 mt-2 tracking-tight">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-inner">
            <i data-lucide="banknote" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-sm flex items-center justify-between group hover:border-indigo-200 transition-all duration-200">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                Jumlah Cabang
            </p>
            <p class="text-2xl font-bold text-slate-900 mt-2 tracking-tight">
                {{ $branches->count() }} <span class="text-sm font-medium text-slate-400">Lokasi</span>
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-inner">
            <i data-lucide="building-2" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-sm flex items-center justify-between group hover:border-indigo-200 transition-all duration-200">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                Stok Menipis
            </p>
            <p class="text-2xl font-bold text-slate-900 mt-2 tracking-tight {{ $lowStock->count() > 0 ? 'text-amber-600' : '' }}">
                {{ $lowStock->count() }} <span class="text-sm font-medium text-slate-400">Item</span>
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl {{ $lowStock->count() > 0 ? 'bg-amber-50 text-amber-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center shadow-inner">
            <i data-lucide="alert-triangle" class="w-6 h-6"></i>
        </div>
    </div>

</div>

{{-- GRID KONTEN BAWAH --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

    <div class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <h2 class="font-bold text-base text-slate-900 flex items-center gap-2">
                <i data-lucide="map-pin" class="w-4 h-4 text-indigo-500"></i>
                Sebaran Cabang Toko
            </h2>
            <a href="{{ route('branches.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Semua</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-3 px-4 rounded-l-xl">Nama Cabang</th>
                        <th class="py-3 px-4 text-right rounded-r-xl">Status Operasional</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($branches as $branch)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 font-medium text-sm text-slate-800">
                                {{ $branch->name }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="py-6 text-center text-sm text-slate-400">Belum ada data cabang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <h2 class="font-bold text-base text-slate-900 flex items-center gap-2">
                <i data-lucide="package-search" class="w-4 h-4 text-amber-500"></i>
                Notifikasi Kontrol Stok
            </h2>
            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">Perlu Restock</span>
        </div>

        <div class="space-y-2 max-h-[280px] overflow-y-auto pr-1">
            @forelse($lowStock as $item)
                <div class="flex justify-between items-center p-3 rounded-xl border border-slate-100 bg-slate-50/40 hover:bg-slate-50 transition-colors">
                    <span class="text-sm font-medium text-slate-700">
                        {{ $item->product->name ?? 'Produk Tidak Diketahui' }}
                    </span>
                    <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-rose-50 text-rose-600 border border-rose-100">
                        Sisa: {{ $item->stock }} Pcs
                    </span>
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-medium text-slate-500">Semua stok produk aman!</p>
                    <p class="text-xs text-slate-400 mt-0.5">Tidak ada barang di bawah ambang batas minimum.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection