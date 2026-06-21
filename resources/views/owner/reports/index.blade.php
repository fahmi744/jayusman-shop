@extends('layouts.app')

@section('title', 'Laporan Owner')

@section('content')

<div class="bg-white rounded-xl border p-6">

    <h2 class="text-xl font-semibold mb-4">
        Laporan Penjualan
    </h2>

    <form method="GET" class="flex gap-3 mb-5">

        <input
            type="date"
            name="start_date"
            class="border rounded-lg p-2">

        <input
            type="date"
            name="end_date"
            class="border rounded-lg p-2">

        <button
            type="submit"
            class="bg-violet-600 text-white px-4 py-2 rounded-lg">

            Filter

        </button>

        <button
            type="button"
            onclick="window.print()"
            class="bg-green-600 text-white px-4 py-2 rounded-lg">

            Cetak

        </button>

    </form>

    <table class="w-full border-collapse mb-10">

        <thead>

            <tr class="border-b">
                <th class="p-3 text-left">Invoice</th>
                <th class="p-3 text-left">Cabang</th>
                <th class="p-3 text-left">Kasir</th>
                <th class="p-3 text-left">Total</th>
                <th class="p-3 text-left">Tanggal</th>
            </tr>

        </thead>

        <tbody>

        @forelse($transactions as $transaction)

            <tr class="border-b">

                <td class="p-3">
                    {{ $transaction->invoice_number }}
                </td>

                <td class="p-3">
                    {{ $transaction->branch->name }}
                </td>

                <td class="p-3">
                    {{ $transaction->user->name }}
                </td>

                <td class="p-3">
                    Rp {{ number_format($transaction->total_amount,0,',','.') }}
                </td>

                <td class="p-3">
                    {{ $transaction->created_at->format('d-m-Y') }}
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="5" class="text-center py-4">
                    Belum ada transaksi
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>


<div class="bg-white rounded-xl border p-6 mt-6">

    <h2 class="text-xl font-semibold mb-4">
        Laporan Stok
    </h2>

    <table class="w-full border-collapse">

        <thead>

            <tr class="border-b">
                <th class="p-3 text-left">Cabang</th>
                <th class="p-3 text-left">Produk</th>
                <th class="p-3 text-left">Stok</th>
                <th class="p-3 text-left">Min Stok</th>
            </tr>

        </thead>

        <tbody>

        @foreach($inventories as $inventory)

            <tr class="border-b">

                <td class="p-3">
                    {{ $inventory->branch->name }}
                </td>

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

        @endforeach

        </tbody>

    </table>

</div>

@endsection