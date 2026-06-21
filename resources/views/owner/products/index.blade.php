@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')

@if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl mb-6 shadow-sm">
        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 shrink-0"></i>
        <p class="text-sm font-medium">{{ session('success') }}</p>
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-6 border-b border-slate-100 gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                Katalog & Inventaris Produk
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">
                Pantau daftar barang, SKU unik, penyesuaian harga modal, serta harga jual ritel.
            </p>
        </div>

        <a href="{{ route('products.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-4 py-2.5 rounded-xl shadow-sm shadow-indigo-100 transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Produk
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-6">SKU Unik</th>
                    <th class="py-3 px-4">Nama Produk</th>
                    <th class="py-3 px-4">Harga Beli (Modal)</th>
                    <th class="py-3 px-4">Harga Jual</th>
                    <th class="py-3 px-4">Satuan</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse($products as $product)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-3.5 px-6">
                            <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-md bg-slate-100 border border-slate-200 text-slate-700">
                                {{ $product->sku }}
                            </span>
                        </td>

                        <td class="py-3.5 px-4 font-semibold text-slate-900">
                            {{ $product->name }}
                        </td>

                        <td class="py-3.5 px-4 text-slate-500 font-medium">
                            Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                        </td>

                        <td class="py-3.5 px-4 text-indigo-600 font-bold">
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </td>

                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-50 border border-slate-200 text-slate-600">
                                {{ strtoupper($product->unit) }}
                            </span>
                        </td>

                        <td class="py-3.5 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                                   title="Edit Produk">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                            class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer"
                                            title="Hapus Produk">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <div class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="package" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-medium">Belum ada daftar produk</p>
                            <p class="text-xs text-slate-400 mt-0.5">Silakan isi komoditas produk dagangan awal Anda di sini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection