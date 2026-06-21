@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')

<div class="bg-white rounded-xl border p-6">

    <h2 class="text-xl font-semibold mb-5">
        Laporan Transaksi
    </h2>

    <form method="GET" class="flex gap-3 mb-5">

        <input
            type="date"
            name="start_date"
            class="border rounded p-2">

        <input
            type="date"
            name="end_date"
            class="border rounded p-2">

        <button
            class="bg-violet-600 text-white px-4 py-2 rounded">

            Filter

        </button>

    </form>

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