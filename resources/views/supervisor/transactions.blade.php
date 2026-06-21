@extends('layouts.app')

@section('title', 'Monitoring Transaksi')

@section('content')

<div class="bg-white rounded-xl border p-6">

    <h2 class="text-xl font-semibold mb-5">
        Monitoring Transaksi
    </h2>

    <table class="w-full">

        <thead>

            <tr class="border-b">
                <th class="p-3 text-left">Invoice</th>
                <th class="p-3 text-left">Kasir</th>
                <th class="p-3 text-left">Total</th>
                <th class="p-3 text-left">Status</th>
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
                    {{ $transaction->user->name }}
                </td>

                <td class="p-3">
                    Rp {{ number_format($transaction->total_amount,0,',','.') }}
                </td>

                <td class="p-3">
                    {{ ucfirst($transaction->status) }}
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

@endsection