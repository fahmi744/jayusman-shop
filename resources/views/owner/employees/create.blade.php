@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')

<div class="bg-white rounded-xl border p-6 max-w-2xl">

<form method="POST" action="{{ route('employees.store') }}">

@csrf

<div class="mb-4">
    <label>Nama</label>

    <input
        type="text"
        name="name"
        class="w-full border rounded-lg p-2">
</div>

<div class="mb-4">
    <label>Email</label>

    <input
        type="email"
        name="email"
        class="w-full border rounded-lg p-2">
</div>

<div class="mb-4">
    <label>Role</label>

    <select
        name="role"
        class="w-full border rounded-lg p-2">

        <option value="manager">Manager</option>
        <option value="supervisor">Supervisor</option>
        <option value="cashier">Cashier</option>
        <option value="warehouse">Warehouse</option>

    </select>

</div>

<div class="mb-4">
    <label>Cabang</label>

    <select
        name="branch_id"
        class="w-full border rounded-lg p-2">

        @foreach($branches as $branch)

            <option value="{{ $branch->id }}">
                {{ $branch->name }}
            </option>

        @endforeach

    </select>

</div>

<button
    class="bg-violet-600 text-white px-4 py-2 rounded-lg">

    Simpan

</button>

</form>

</div>

@endsection