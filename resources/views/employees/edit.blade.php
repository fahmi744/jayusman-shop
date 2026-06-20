@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')

<div class="bg-white rounded-xl border p-6 max-w-2xl">

    <h2 class="text-xl font-semibold mb-5">
        Edit Karyawan
    </h2>

    <form>

        <div class="mb-4">
            <label class="block mb-2">Nama</label>
            <input type="text"
                value="Contoh User"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">Email</label>
            <input type="email"
                value="user@mail.com"
                class="w-full border rounded-lg p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-2">Role</label>

            <select class="w-full border rounded-lg p-2">
                <option selected>Manager</option>
                <option>Supervisor</option>
                <option>Cashier</option>
                <option>Warehouse</option>
            </select>
        </div>

        <button
            class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Update
        </button>

    </form>

</div>

@endsection