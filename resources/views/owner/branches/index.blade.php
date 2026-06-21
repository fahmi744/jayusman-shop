@extends('layouts.app')

@section('title', 'Manajemen Cabang')

@section('content')

<div class="bg-white rounded-xl border border-gray-200 p-6">

    <div class="flex justify-between items-center mb-5">
        <h2 class="text-xl font-semibold">
            Daftar Cabang
        </h2>

        <a href="{{ route('branches.create') }}"
           class="bg-violet-600 text-white px-4 py-2 rounded-lg hover:bg-violet-700">
            + Tambah Cabang
        </a>
    </div>

    <table class="w-full border-collapse">

        <thead>
            <tr class="border-b">
                <th class="text-left py-3">Kode</th>
                <th class="text-left py-3">Nama Cabang</th>
                <th class="text-left py-3">Kota</th>
                <th class="text-left py-3">Alamat</th>
                <th class="text-left py-3">Telepon</th>
                <th class="text-left py-3">Status</th>
                <th class="text-center py-3">Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($branches as $branch)

                <tr class="border-b">

                    <td class="py-3">
                        {{ $branch->code }}
                    </td>

                    <td class="py-3">
                        {{ $branch->name }}
                    </td>

                    <td class="py-3">
                        {{ $branch->city }}
                    </td>

                    <td class="py-3">
                        {{ $branch->address }}
                    </td>

                    <td class="py-3">
                        {{ $branch->phone }}
                    </td>

                    <td class="py-3">
                        {{ $branch->is_active ? 'Aktif' : 'Nonaktif' }}
                    </td>

                    <td class="py-3 text-center">

                        <a href="{{ route('branches.edit', $branch->id) }}"
                           class="text-blue-600">
                            Edit
                        </a>

                        <form action="{{ route('branches.destroy', $branch->id) }}"
                            method="POST"
                            class="inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Yakin ingin menghapus cabang ini?')"
                                class="text-red-600">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center py-6 text-gray-500">
                        Belum ada data cabang
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection