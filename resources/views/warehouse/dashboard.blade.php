@extends('layouts.app')

@section('title','Dashboard Gudang')

@section('content')

<div class="grid md:grid-cols-2 gap-6">

    <div class="bg-white border rounded-xl p-5">
        <h3>Total Stok</h3>

        <p class="text-3xl font-bold">
            {{ $totalStock }}
        </p>
    </div>

    <div class="bg-white border rounded-xl p-5">
        <h3>Stok Menipis</h3>

        <p class="text-3xl font-bold text-red-600">
            {{ $lowStock }}
        </p>
    </div>

</div>

@endsection