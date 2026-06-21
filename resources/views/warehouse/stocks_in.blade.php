@extends('layouts.app')

@section('title', 'Barang Masuk')

@section('content')

<div class="max-w-xl mx-auto bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900 tracking-tight flex items-center gap-2">
            <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600"><i data-lucide="arrow-down-left" class="w-4 h-4"></i></span>
            Pencatatan Barang Masuk (Restock)
        </h2>
        <p class="text-xs text-slate-400 mt-1">Formulir penambahan inventori pasokan produk ke dalam sistem gudang.</p>
    </div>

    <form method="POST" action="{{ route('warehouse.stocks_in') }}" class="p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Pilih Produk</label>
            <select name="product_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all cursor-pointer">
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-2">Jumlah Kuantitas Masuk</label>
            <input type="number" 
                   name="quantity" 
                   min="1" 
                   placeholder="Contoh: 50"
                   class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
        </div>

        <button type="submit" 
                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm py-3 rounded-xl transition-colors shadow-sm shadow-emerald-100 cursor-pointer">
            Konfirmasi Tambah Stok
        </button>
    </form>
</div>

@endsection