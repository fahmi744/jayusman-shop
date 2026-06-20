@extends('layouts.app')

@section('title', 'Dashboard Manager')

@section('content')

<div class="grid grid-cols-4 gap-4">

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-gray-500">Transaksi Hari Ini</h3>
        <p class="text-3xl font-bold mt-2">125</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-gray-500">Pendapatan Hari Ini</h3>
        <p class="text-3xl font-bold mt-2">Rp 4.500.000</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-gray-500">Jumlah Karyawan</h3>
        <p class="text-3xl font-bold mt-2">18</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-gray-500">Produk Stok Menipis</h3>
        <p class="text-3xl font-bold mt-2">6</p>
    </div>

</div>

<div class="bg-white mt-6 p-6 rounded-xl shadow">

    <h2 class="font-bold text-xl mb-4">
        Aktivitas Cabang Hari Ini
    </h2>

    <p class="text-gray-500">
        Ringkasan transaksi dan aktivitas cabang akan tampil di sini.
    </p>

</div>

@endsection