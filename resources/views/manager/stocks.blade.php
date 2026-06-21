@extends('layouts.app')

@section('title', 'Stok Cabang')

@section('content')

<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900 tracking-tight">Kuantitas Stok Produk</h2>
        <p class="text-xs text-slate-400 mt-0.5">Pantau sisa komoditas ritel di rak pajang dan gudang penyimpanan internal.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                    <th class="py-3 px-6">Nama Komoditas Barang</th>
                    <th class="py-3 px-4 text-center">Stok Tersedia</th>
                    <th class="py-3 px-6 text-center">Ambang Batas Minimum</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse($inventories as $inventory)
                    @php $isLow = $inventory->stock <= $inventory->min_stock; @endphp
                    <tr class="hover:bg-slate-50/50 transition-colors {{ $isLow ? 'bg-rose-50/20' : '' }}">
                        <td class="py-3.5 px-6 font-semibold text-slate-900">
                            {{ $inventory->product->name }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="font-mono font-bold {{ $isLow ? 'text-rose-600' : 'text-slate-900' }}">
                                {{ $inventory->stock }}
                            </span>
                            @if($isLow)
                                <span class="ml-1 text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-100 px-1.5 py-0.5 rounded-md uppercase">Limit</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-6 text-center font-mono text-slate-400 text-xs">
                            {{ $inventory->min_stock }}
                        </td>
                    </tr>
                @empty
                    @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection