@extends('layouts.app')

@section('title', 'Laporan Owner')

@section('content')

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #printArea, #printArea * {
            visibility: visible;
        }
        #printArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
    }
</style>

<div id="printArea" class="space-y-6">

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                    Laporan Ringkasan Penjualan
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Analisis riwayat mutasi transaksi omzet masuk yang berhasil dibukukan oleh kasir.
                </p>
            </div>

            <form method="GET" class="no-print flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3 py-1.5 focus-within:border-indigo-500 focus-within:ring-4 focus-within:ring-indigo-500/10 transition-all">
                    <input type="date"
                           name="start_date"
                           value="{{ request('start_date') }}"
                           class="bg-transparent text-sm text-slate-700 outline-none cursor-pointer">
                    <span class="text-xs text-slate-400 font-semibold px-1">s/d</span>
                    <input type="date"
                           name="end_date"
                           value="{{ request('end_date') }}"
                           class="bg-transparent text-sm text-slate-700 outline-none cursor-pointer">
                </div>

                <button type="submit"
                        class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition-colors shadow-sm shadow-indigo-100 cursor-pointer">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    Filter
                </button>

                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition-colors shadow-sm shadow-emerald-100 cursor-pointer">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    Cetak
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-3 px-6">Nomor Invoice</th>
                        <th class="py-3 px-4">Cabang</th>
                        <th class="py-3 px-4">Kasir Penanggungjawab</th>
                        <th class="py-3 px-4 text-right">Total Transaksi</th>
                        <th class="py-3 px-6 text-center">Tanggal Pembayaran</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-6 font-mono text-xs font-bold text-slate-900">
                                #{{ $transaction->invoice_number }}
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-700">
                                {{ $transaction->branch->name }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-500">
                                {{ $transaction->user->name }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold text-emerald-600">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-6 text-center text-slate-500 text-xs">
                                {{ $transaction->created_at->format('d-m-Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="receipt" class="w-6 h-6"></i>
                                </div>
                                <p class="text-sm font-medium">Belum ada transaksi</p>
                                <p class="text-xs text-slate-400 mt-0.5">Tidak ditemukan rekaman penjualan pada periode rentang waktu terpilih.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                Laporan Kontrol Stok & Inventori
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">
                Pantau sisa kuantitas komoditas di gudang toko untuk mencegah keterlambatan suplai.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-3 px-6">Lokasi Cabang</th>
                        <th class="py-3 px-4">Nama Produk / Barang</th>
                        <th class="py-3 px-4 text-center">Stok Saat Ini</th>
                        <th class="py-3 px-6 text-center">Ambang Batas Minimum</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse($inventories as $inventory)
                        @php
                            $isLowStock = $inventory->stock <= $inventory->min_stock;
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors {{ $isLowStock ? 'bg-amber-50/40 hover:bg-amber-50/70' : '' }}">
                            <td class="py-3.5 px-6 font-medium text-slate-900">
                                {{ $inventory->branch->name }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                {{ $inventory->product->name }}
                            </td>
                            
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-mono font-bold {{ $isLowStock ? 'text-rose-600' : 'text-slate-900' }}">
                                    {{ $inventory->stock }}
                                </span>
                                @if($isLowStock)
                                    <span class="inline-flex items-center ml-1 text-[10px] bg-rose-50 text-rose-600 border border-rose-100 px-1.5 py-0.5 rounded-md font-semibold uppercase tracking-wide">
                                        Limit
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-6 text-center font-mono text-slate-400 text-xs">
                                {{ $inventory->min_stock }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="box" class="w-6 h-6"></i>
                                </div>
                                <p class="text-sm font-medium">Data inventori kosong</p>
                                <p class="text-xs text-slate-400 mt-0.5">Belum ada relasi alokasi stok produk untuk tiap cabang.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection