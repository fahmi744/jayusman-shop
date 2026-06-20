@extends('layouts.app')

@section('title', 'Karyawan Cabang')

@section('content')

<div class="bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-5">
        Karyawan Cabang
    </h2>

    <table class="w-full border">

        <thead class="bg-gray-100">

            <tr>
                <th class="border p-3">Nama</th>
                <th class="border p-3">Role</th>
                <th class="border p-3">Status</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td class="border p-2">Budi</td>
                <td class="border p-2">Supervisor</td>
                <td class="border p-2">Aktif</td>
            </tr>

            <tr>
                <td class="border p-2">Sinta</td>
                <td class="border p-2">Cashier</td>
                <td class="border p-2">Aktif</td>
            </tr>

        </tbody>

    </table>

</div>

@endsection