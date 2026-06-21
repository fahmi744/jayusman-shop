@extends('layouts.app')

@section('title', 'Laporan Cabang')

@section('content')

<style>
    @media print {
        body * { visibility: hidden; }
        #printSection, #printSection * { visibility: visible; }
        #printSection { position: absolute; left: 0; top: 0; width: 100%; }
        .no-print { display: none !important; }
    }
</style>

<div id="printSection" class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Berkas Laporan Transaksi</h2>
            <p class="text-xs text-slate-400 mt-0.5">Arsip fisik rangkuman pembukuan performa kasir cabang.</p>
        </div>

        <button onclick="window.print()"
                class="no-print inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-4 py-2 rounded-xl transition-colors shadow-sm cursor-pointer">
            <i data-lucide="printer" class="w-4 h-4"></i>
            Cetak
        </button>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                <th class="py-3 px-6">Invoice</th>
                <th class="py-3 px-4">Kasir</th>
                <th class="py-3 px-4 text-right">Total Transaksi</th>
                <th class="py-3 px-6 text-center">Tanggal Pembayaran</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @foreach($transactions as $transaction)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3.5 px-6 font-mono text-xs font-bold text-slate-900">#{{ $transaction->invoice_number }}</td>
                    <td class="py-3.5 px-4 font-medium text-slate-700">{{ $transaction->user->name }}</td>
                    <td class="py-3.5 px-4 text-right font-bold text-emerald-600">Rp {{ number_format($transaction->total_amount,0,',','.') }}</td>
                    <td class="py-3.5 px-6 text-center text-slate-400 text-xs">{{ $transaction->created_at->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection