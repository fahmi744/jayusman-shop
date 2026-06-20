@extends('layouts.app')

@section('title', 'Transaksi Cabang')

@section('content')

<div class="bg-white p-6 rounded-xl shadow">

    <div class="flex justify-between mb-5">

        <h2 class="text-2xl font-bold">
            Daftar Transaksi
        </h2>

    </div>

    <table class="w-full border">

        <thead class="bg-gray-100">

            <tr>
                <th class="p-3 border">No</th>
                <th class="p-3 border">Tanggal</th>
                <th class="p-3 border">Kasir</th>
                <th class="p-3 border">Total</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td class="border p-2">1</td>
                <td class="border p-2">2026-06-20</td>
                <td class="border p-2">Andi</td>
                <td class="border p-2">Rp 250.000</td>
            </tr>

        </tbody>

    </table>

</div>

@endsection