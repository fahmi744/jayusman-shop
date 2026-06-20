@extends('layouts.app')

@section('title', 'Produk')

@section('content')

<div class="bg-white rounded-xl p-6 shadow">

    <div class="flex justify-between items-center mb-5">

        <h2 class="text-2xl font-bold">
            Daftar Produk
        </h2>

        <a href="{{ route('products.create') }}"
            class="bg-violet-600 text-white px-4 py-2 rounded-lg">

            + Tambah Produk

        </a>

    </div>

    <table class="w-full border-collapse">

        <thead>

            <tr class="bg-gray-100">

                <th class="border p-2">SKU</th>
                <th class="border p-2">Nama Produk</th>
                <th class="border p-2">Harga Beli</th>
                <th class="border p-2">Harga Jual</th>
                <th class="border p-2">Satuan</th>
                <th class="border p-2">Aksi</th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td class="border p-2">SKU001</td>
                <td class="border p-2">Indomie Goreng</td>
                <td class="border p-2">2500</td>
                <td class="border p-2">3500</td>
                <td class="border p-2">pcs</td>

                <td class="border p-2">

                    <a href="#"
                        class="bg-blue-500 text-white px-3 py-1 rounded">

                        Edit

                    </a>

                </td>

            </tr>

        </tbody>

    </table>

</div>

@endsection