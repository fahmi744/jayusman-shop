transaction.blade.php
@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    
    <div class="lg:col-span-1 bg-white border border-slate-200/70 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-md font-bold text-slate-900 tracking-tight">Input Pembelanjaan</h2>
            <p class="text-xs text-slate-400 mt-0.5">Pilih produk dan tentukan jumlah unit keluar belanja.</p>
        </div>

        <div class="p-5">
            @if(session('success'))
                <div class="flex items-center gap-2.5 bg-emerald-50 text-emerald-800 border border-emerald-100 p-3.5 rounded-xl mb-4 text-sm font-medium">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="flex items-center gap-2.5 bg-rose-50 text-rose-800 border border-rose-100 p-3.5 rounded-xl mb-4 text-sm font-medium">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 text-rose-800 border border-rose-100 p-3.5 rounded-xl mb-4 text-xs font-medium">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('cashier.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Komoditas Produk</label>
                    <select name="product_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all cursor-pointer">
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Jumlah Kuantitas (Qty)</label>
                    <input type="number" 
                           name="quantity" 
                           min="1" 
                           placeholder="Contoh: 2"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm py-3 rounded-xl transition-all shadow-sm shadow-indigo-100 cursor-pointer">
                    Simpan & Amankan Transaksi
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white border border-slate-200/70 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h3 class="text-md font-bold text-slate-900 tracking-tight">Riwayat Transaksi Saya</h3>
            <p class="text-xs text-slate-400 mt-0.5">Daftar bundel struk nota penjualan yang Anda tangani hari ini.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-3 px-6">No. Invoice</th>
                        <th class="py-3 px-4 text-right">Total Nominal</th>
                        <th class="py-3 px-6 text-center">Waktu Cetak Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-6 font-mono text-xs font-bold text-slate-900">
                                #{{ $transaction->invoice_number }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold text-emerald-600">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-6 text-center text-slate-400 text-xs">
                                {{ $transaction->created_at->format('d-m-Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="printer" class="w-6 h-6"></i>
                                </div>
                                <p class="text-sm font-medium">Anda belum mencetak transaksi</p>
                                <p class="text-xs text-slate-400 mt-0.5">Struk belanja yang berhasil diproses akan tampil di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection