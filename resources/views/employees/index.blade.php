@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')

<div class="bg-white rounded-xl border p-6">

    <div class="flex justify-between items-center mb-5">
        <h2 class="text-xl font-semibold">
            Daftar Karyawan
        </h2>

        <a href="{{ route('employees.create') }}"
           class="bg-violet-600 text-white px-4 py-2 rounded-lg">
            + Tambah Karyawan
        </a>
    </div>

    <table class="w-full border-collapse">
        <thead>
            <tr class="border-b">
                <th class="text-left p-3">Nama</th>
                <th class="text-left p-3">Email</th>
                <th class="text-left p-3">Role</th>
                <th class="text-left p-3">Aksi</th>
            </tr>
        </thead>

        <tbody>

            <tr class="border-b">
                <td class="p-3">Contoh User</td>
                <td class="p-3">user@mail.com</td>
                <td class="p-3">Manager</td>

                <td class="p-3">
                    <a href="{{ route('employees.edit',1) }}"
                       class="text-blue-600">
                        Edit
                    </a>
                </td>
            </tr>

        </tbody>
    </table>

</div>

@endsection