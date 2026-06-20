@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="bg-white rounded-xl p-6 shadow max-w-3xl">

    <h2 class="text-2xl font-bold mb-5">
        Edit Produk
    </h2>

    <form method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block mb-1">
                Nama Produk
            </label>

            <input
                type="text"
                value="Indomie Goreng"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-1">
                SKU
            </label>

            <input
                type="text"
                value="SKU001"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-1">
                Harga Beli
            </label>

            <input
                type="number"
                value="2500"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-1">
                Harga Jual
            </label>

            <input
                type="number"
                value="3500"
                class="w-full border rounded-lg p-2">

        </div>

        <div class="mb-4">

            <label class="block mb-1">
                Satuan
            </label>

            <input
                type="text"
                value="pcs"
                class="w-full border rounded-lg p-2">

        </div>

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg">

            Update

        </button>

    </form>

</div>

@endsection