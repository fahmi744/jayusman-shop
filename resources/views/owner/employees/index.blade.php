            @extends('layouts.app')

            @section('title', 'Data Karyawan')

            @section('content')

            @if(session('success'))

                <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">

                    {{ session('success') }}

                </div>

            @endif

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

        <td class="p-3 text-center">

            <a href="{{ route('employees.edit', $employee->id) }}"
            class="text-blue-600 mr-3">
                Edit
            </a>

            <form action="{{ route('employees.destroy', $employee->id) }}"
                method="POST"
                class="inline">

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    onclick="return confirm('Yakin ingin menghapus karyawan ini?')"
                    class="text-red-600">

                    Hapus

                </button>

            </form>

        </td>

    </tr>

    @empty

    <tr>
        <td colspan="4" class="text-center py-5">
            Belum ada data karyawan
        </td>
    </tr>

    @endforelse

    </tbody>
                </table>

            </div>

            @endsection