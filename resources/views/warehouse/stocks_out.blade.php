@extends('layouts.app')

@section('title','Barang Keluar')

@section('content')

<div class="bg-white rounded-xl border p-6">

    <form method="POST" action="{{ route('warehouse.stocks_out') }}">
        @csrf

        <div class="mb-4">
            <label>Produk</label>

            <select name="product_id" class="w-full border rounded p-2">

                @foreach($products as $product)

                    <option value="{{ $product->id }}">
                        {{ $product->name }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="mb-4">
            <label>Jumlah</label>

            <input
                type="number"
                name="quantity"
                min="1"
                class="w-full border rounded p-2">
        </div>

        <button
            type="submit"
            class="bg-red-600 text-white px-4 py-2 rounded">

            Kurangi Stok

        </button>

    </form>

</div>

@endsection