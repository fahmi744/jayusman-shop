@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<div class="bg-white rounded-xl border p-6 max-w-2xl">

<form method="POST" action="{{ route('products.store') }}">
@csrf

<div class="mb-4">
    <label>Nama Produk</label>
    <input type="text"
           name="name"
           class="w-full border rounded-lg p-2">
</div>

<div class="mb-4">
    <label>SKU</label>
    <input type="text"
           name="sku"
           class="w-full border rounded-lg p-2">
</div>

<div class="mb-4">
    <label>Harga Beli</label>
    <input type="number"
           name="cost_price"
           class="w-full border rounded-lg p-2">
</div>

<div class="mb-4">
    <label>Harga Jual</label>
    <input type="number"
           name="selling_price"
           class="w-full border rounded-lg p-2">
</div>

<div class="mb-4">
    <label>Satuan</label>

    <select name="unit"
            class="w-full border rounded-lg p-2">

        <option value="pcs">pcs</option>
        <option value="box">box</option>
        <option value="pack">pack</option>

    </select>
</div>

<button
    class="bg-violet-600 text-white px-4 py-2 rounded-lg">

    Simpan

</button>

</form>

</div>

@endsection