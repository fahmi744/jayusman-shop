@extends('layouts.app')

@section('title', 'Dashboard Manager')

@section('content')

<div class="grid md:grid-cols-4 gap-6">

    <div class="bg-white border rounded-xl p-5">
        <h3 class="text-gray-500">
            Penjualan Hari Ini
        </h3>

        <p class="text-2xl font-bold mt-2">
            Rp {{ number_format($todayRevenue,0,',','.') }}
        </p>
    </div>

    <div class="bg-white border rounded-xl p-5">
        <h3 class="text-gray-500">
            Transaksi Hari Ini
        </h3>

        <p class="text-2xl font-bold mt-2">
            {{ $transactionCount }}
        </p>
    </div>

    <div class="bg-white border rounded-xl p-5">
        <h3 class="text-gray-500">
            Stok Menipis
        </h3>

        <p class="text-2xl font-bold mt-2">
            {{ $lowStock }}
        </p>
    </div>

    <div class="bg-white border rounded-xl p-5">
        <h3 class="text-gray-500">
            Karyawan
        </h3>

        <p class="text-2xl font-bold mt-2">
            {{ $employeeCount }}
        </p>
    </div>

</div>

@endsection