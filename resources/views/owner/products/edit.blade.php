@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="max-w-2xl bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6">
    <div class="border-b border-slate-100 pb-4 mb-6">
        <h2 class="text-lg font-bold text-slate-900 tracking-tight">
            Perbarui Detail Produk
        </h2>
        <p class="text-xs text-slate-400 mt-0.5">
            Lakukan modifikasi spesifikasi barang atau pembaruan berkala pada harga jual dagang.
        </p>
    </div>

    <form method="POST" action="{{ route('products.update', $product->id) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Produk</label>
            <input type="text"
                   name="name"
                   value="{{ $product->name }}"
                   required
                   class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kode SKU</label>
                <input type="text"
                       name="sku"
                       value="{{ $product->sku }}"
                       required
                       class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-mono text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Satuan Kemasan (Unit)</label>
                <select name="unit"
                        class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all appearance-none cursor-pointer">
                    <option value="pcs" {{ $product->unit == 'pcs' ? 'selected' : '' }}>pcs (Pieces)</option>
                    <option value="box" {{ $product->unit == 'box' ? 'selected' : '' }}>box</option>
                    <option value="pack" {{ $product->unit == 'pack' ? 'selected' : '' }}>pack</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga Beli Modal (Rp)</label>
                <input type="number"
                       name="cost_price"
                       value="{{ $product->cost_price }}"
                       required
                       class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga Jual Ritel (Rp)</label>
                <input type="number"
                       name="selling_price"
                       value="{{ $product->selling_price }}"
                       required
                       class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('products.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                Kembali
            </a>
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl shadow-sm shadow-indigo-100 transition-all cursor-pointer">
                Perbarui Informasi
            </button>
        </div>

    </form>
</div>

@endsection