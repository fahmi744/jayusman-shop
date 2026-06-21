@extends('layouts.app')

@section('title', 'Dashboard Supervisor')

@section('content')

<div class="grid md:grid-cols-2 gap-6">

    <div class="bg-white border rounded-xl p-5">

        <h3 class="text-gray-500">
            Transaksi Hari Ini
        </h3>

        <p class="text-3xl font-bold mt-2">
            {{ $todayTransaction }}
        </p>

    </div>

    <div class="bg-white border rounded-xl p-5">

        <h3 class="text-gray-500">
            Pendapatan Hari Ini
        </h3>

        <p class="text-3xl font-bold mt-2">
            Rp {{ number_format($todayRevenue,0,',','.') }}
        </p>

    </div>

</div>

@endsection