@extends('layouts.app')

@section('title', 'Laporan Cabang')

@section('content')

<div class="bg-white rounded-xl border p-6">

    <div class="flex justify-between items-center mb-5">

        <h2 class="text-xl font-semibold">
            Laporan Transaksi Cabang
        </h2>

        <button
            onclick="window.print()"
            class="bg-green-600 text-white px-4 py-2 rounded-lg">

            Cetak

        </button>

    </div>

    <table class="w-full">

        <thead>

            <tr class="border-b">
                <th class="p-3 text-left">Invoice</th>
                <th class="p-3 text-left">Kasir</th>
                <th class="p-3 text-left">Total</th>
                <th class="p-3 text-left">Tanggal</th>
            </tr>

        </thead>

        <tbody>

        @foreach($transactions as $transaction)

            <tr class="border-b">

                <td class="p-3">
                    {{ $transaction->invoice_number }}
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

        @endforeach

        </tbody>

    </table>

</div>

@endsection