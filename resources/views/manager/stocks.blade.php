@extends('layouts.app')

@section('title', 'Stok Cabang')

@section('content')

<div class="bg-white rounded-xl border p-6">

    <h2 class="text-xl font-semibold mb-5">
        Data Stok
    </h2>

    <table class="w-full">

        <thead>

            <tr class="border-b">
                <th class="p-3 text-left">Produk</th>
                <th class="p-3 text-left">Stok</th>
                <th class="p-3 text-left">Min Stok</th>
            </tr>

        </thead>

        <tbody>

        @forelse($inventories as $inventory)

            <tr class="border-b">

                <td class="p-3">
                    {{ $inventory->product->name }}
                </td>

                <td class="p-3">
                    {{ $inventory->stock }}
                </td>

                <td class="p-3">
                    {{ $inventory->min_stock }}
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="3" class="text-center py-5">
                    Belum ada data stok
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection