@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="bg-white rounded-xl border p-6 max-w-2xl">

    <h2 class="text-xl font-semibold mb-5">
        Edit Produk
    </h2>

    <form method="POST"
          action="{{ route('products.update', $product->id) }}">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-2">
                Nama Produk
            </label>

            <input
                type="text"
                name="name"
                value="{{ $product->name }}"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">
                SKU
            </label>

            <input
                type="text"
                name="sku"
                value="{{ $product->sku }}"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">
                Harga Beli
            </label>

            <input
                type="number"
                name="cost_price"
                value="{{ $product->cost_price }}"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">
                Harga Jual
            </label>

            <input
                type="number"
                name="selling_price"
                value="{{ $product->selling_price }}"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">
                Satuan
            </label>

            <select
                name="unit"
                class="w-full border rounded-lg p-2">

                <option value="pcs"
                    {{ $product->unit == 'pcs' ? 'selected' : '' }}>
                    pcs
                </option>

                <option value="box"
                    {{ $product->unit == 'box' ? 'selected' : '' }}>
                    box
                </option>

                <option value="pack"
                    {{ $product->unit == 'pack' ? 'selected' : '' }}>
                    pack
                </option>

            </select>

        </div>

        <div class="flex gap-2">

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">

                Update

            </button>

            <a href="{{ route('products.index') }}"
               class="bg-gray-300 px-4 py-2 rounded-lg">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection