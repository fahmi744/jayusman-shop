@extends('layouts.app')

@section('title', 'Karyawan Cabang')

@section('content')

<div class="bg-white rounded-xl border p-6">

    <h2 class="text-xl font-semibold mb-5">
        Karyawan Cabang
    </h2>

    <table class="w-full">

        <thead>

            <tr class="border-b">
                <th class="p-3 text-left">Nama</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Role</th>
            </tr>

        </thead>

        <tbody>

        @forelse($employees as $employee)

            <tr class="border-b">

                <td class="p-3">
                    {{ $employee->name }}
                </td>

                <td class="p-3">
                    {{ $employee->email }}
                </td>

                <td class="p-3">
                    {{ ucfirst($employee->role) }}
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="3" class="text-center py-5">
                    Belum ada data karyawan
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection