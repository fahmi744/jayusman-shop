@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')

<div class="bg-white border rounded-xl p-6">

    <h2 class="text-xl font-semibold mb-5">
        Transaksi Penjualan
    </h2>

    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">

            {{ session('success') }}

        </div>

    @endif
    
    @if(session('error'))

    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">

        {{ session('error') }}

    </div>

@endif

    @if($errors->any())

        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST"
          action="{{ route('cashier.store') }}">

        @csrf

        <div class="mb-4">

            <label class="block mb-2">
                Produk
            </label>

            <select
                name="product_id"
                class="w-full border rounded p-2">

                @foreach($products as $product)

                    <option value="{{ $product->id }}">
    {{ $product->name }}
</option>

                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Jumlah
            </label>

            <input
                type="number"
                name="quantity"
                min="1"
                class="w-full border rounded p-2">

        </div>

        <button
            type="submit"
            class="bg-violet-600 text-white px-4 py-2 rounded">

            Simpan Transaksi

        </button>

    </form>

    <hr class="my-6">

<h3 class="text-lg font-semibold mb-4">
    Riwayat Transaksi Saya
</h3>

<table class="w-full border-collapse">

    <thead>

        <tr class="border-b">
            <th class="text-left p-3">Invoice</th>
            <th class="text-left p-3">Total</th>
            <th class="text-left p-3">Tanggal</th>
        </tr>

    </thead>

    <tbody>

    @forelse($transactions as $transaction)

        <tr class="border-b">

            <td class="p-3">
                {{ $transaction->invoice_number }}
            </td>

            <td class="p-3">
                Rp {{ number_format($transaction->total_amount,0,',','.') }}
            </td>

            <td class="p-3">
                {{ $transaction->created_at->format('d-m-Y H:i') }}
            </td>

        </tr>

    @empty

        <tr>

            <td colspan="3" class="text-center p-4">

                Belum ada transaksi

            </td>

        </tr>

    @endforelse

    </tbody>

</table>
    

</div>

@endsection