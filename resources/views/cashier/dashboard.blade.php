@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

<div class="grid md:grid-cols-2 gap-6">

    <div class="bg-white rounded-xl border p-5">

        <h3 class="text-gray-500 text-sm">
            Transaksi Hari Ini
        </h3>

        <p class="text-3xl font-bold mt-2">
            {{ $todayTransaction }}
        </p>

    </div>

    <div class="bg-white rounded-xl border p-5">

        <h3 class="text-gray-500 text-sm">
            Pendapatan Hari Ini
        </h3>

        <p class="text-3xl font-bold mt-2">
            Rp {{ number_format($todayRevenue,0,',','.') }}
        </p>

    </div>

</div>

<div class="mt-6">

    <a href="{{ route('cashier.transaction') }}"
       class="bg-violet-600 text-white px-4 py-2 rounded-lg">

        + Buat Transaksi

    </a>

</div>

@endsection