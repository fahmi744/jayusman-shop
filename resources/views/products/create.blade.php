@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<div class="bg-white rounded-xl p-6 shadow max-w-3xl">

    <h2 class="text-2xl font-bold mb-5">
        Tambah Produk
    </h2>

    <form method="POST">

        @csrf

        <div class="mb-4">

            <label class="block mb-1">
                Nama Produk
            </label>

            <input
                type="text"
                name="name"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-1">
                SKU
            </label>

            <input
                type="text"
                name="sku"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-1">
                Harga Beli
            </label>

            <input
                type="number"
                name="cost_price"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-1">
                Harga Jual
            </label>

            <input
                type="number"
                name="selling_price"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-1">
                Satuan
            </label>

            <input
                type="text"
                name="unit"
                value="pcs"
                class="w-full border rounded-lg p-2">

        </div>

        <button
            type="submit"
            class="bg-green-600 text-white px-4 py-2 rounded-lg">

            Simpan

        </button>

    </form>

</div>

@endsection