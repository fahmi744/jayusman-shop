@extends('layouts.app')

@section('title', 'Transaksi Cabang')

@section('content')

<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900 tracking-tight">Data Log Transaksi</h2>
        <p class="text-xs text-slate-400 mt-0.5">Daftar rekaman struktur nota belanja konsumen di cabang ini.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-6">No. Invoice</th>
                    <th class="py-3 px-4">Kasir Penanggungjawab</th>
                    <th class="py-3 px-4 text-right">Total Belanja</th>
                    <th class="py-3 px-6 text-center">Tanggal Transaksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse($transactions as $transaction)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-3.5 px-6 font-mono text-xs font-bold text-slate-900">
                            #{{ $transaction->invoice_number }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-700">
                            {{ $transaction->user->name }}
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-emerald-600">
                            Rp {{ number_format($transaction->total_amount,0,',','.') }}
                        </td>
                        <td class="py-3.5 px-6 text-center text-slate-400 text-xs">
                            {{ $transaction->created_at->format('d-m-Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="receipt" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-medium">Belum ada transaksi keluar</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection