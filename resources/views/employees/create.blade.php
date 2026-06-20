@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')

<div class="bg-white rounded-xl border p-6 max-w-2xl">

    <h2 class="text-xl font-semibold mb-5">
        Tambah Karyawan
    </h2>

    <form>

        <div class="mb-4">
            <label class="block mb-2">Nama</label>
            <input type="text"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">Email</label>
            <input type="email"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">Role</label>

            <select class="w-full border rounded-lg p-2">
                <option>Manager</option>
                <option>Supervisor</option>
                <option>Cashier</option>
                <option>Warehouse</option>
            </select>
        </div>

        <button
            class="bg-violet-600 text-white px-4 py-2 rounded-lg">
            Simpan
        </button>

    </form>

</div>

@endsection