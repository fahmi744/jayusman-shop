@extends('layouts.app')

@section('title', 'Stok Cabang')

@section('content')

<div class="bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-5">
        Stok Barang Cabang
    </h2>

    <table class="w-full border">

        <thead class="bg-gray-100">

            <tr>
                <th class="border p-3">Produk</th>
                <th class="border p-3">Stok</th>
                <th class="border p-3">Status</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td class="border p-2">Indomie Goreng</td>
                <td class="border p-2">120</td>
                <td class="border p-2 text-green-600">
                    Aman
                </td>
            </tr>

            <tr>
                <td class="border p-2">Aqua 600ml</td>
                <td class="border p-2">5</td>
                <td class="border p-2 text-red-600">
                    Menipis
                </td>
            </tr>

        </tbody>

    </table>

</div>

@endsection